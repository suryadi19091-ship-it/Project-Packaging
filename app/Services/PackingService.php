<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\Kontainer;

class PackingService
{
    /**
     * Run 3D Bin Packing algorithm on a list of items and container type(s).
     *
     * @param array $itemIds Array of item IDs to pack and their quantities. e.g. [['id' => 1, 'qty' => 5], ...]
     * @param int $containerId The container type ID.
     * @param bool $multiContainer Whether to pack into multiple containers if they exceed capacity.
     * @return array
     */
    public function packItems(array $itemsInput, int $containerId, bool $multiContainer = true): array
    {
        // 1. Fetch container details
        $container = Kontainer::findOrFail($containerId);
        $cW = $container->panjang; // Width / Length (X axis)
        $cH = $container->tinggi;  // Height (Y axis)
        $cD = $container->lebar;   // Depth / Width (Z axis)
        $maxWeight = $container->kapasitas_berat;

        // 2. Fetch and prepare flat list of items to pack based on quantities
        $itemsToPack = [];
        foreach ($itemsInput as $input) {
            $barang = Barang::with('kategoriBarang')->findOrFail($input['id']);
            $qty = $input['qty'] ?? 1;
            for ($i = 0; $i < $qty; $i++) {
                $itemsToPack[] = [
                    'id' => $barang->id,
                    'nama_barang' => $barang->nama_barang,
                    'w' => $barang->panjang,
                    'h' => $barang->tinggi,
                    'd' => $barang->lebar,
                    'weight' => $barang->berat,
                    'warna' => $barang->warna,
                    'jenis_barang' => $barang->jenis_barang,
                    'kategori' => $barang->kategoriBarang->nama_kategori ?? 'Umum',
                    'fragile' => $barang->status_fragile,
                    'max_stack' => $barang->maksimal_tumpukan,
                ];
            }
        }

        // 3. Advanced Multi-Tier Logistics Sorting (Physical-Based Stacking):
        // Sort items by priority:
        // Tier 1: Non-fragile first, fragile second (prevents placing heavy items on fragile items)
        // Tier 2: Weight descending (heavy items at the bottom to maintain lower center of gravity)
        // Tier 3: Volume descending (large foundation items packed first to minimize unused gaps)
        // Tier 4: Footprint Area descending (wider items packed first for maximum stacking stability)
        usort($itemsToPack, function ($a, $b) {
            // Tier 1: Fragility Check
            if ($a['fragile'] !== $b['fragile']) {
                return $a['fragile'] ? 1 : -1; // Non-fragile first (0), Fragile last (1)
            }
            
            // Tier 2: Weight Check (Heavier items first)
            if ($a['weight'] !== $b['weight']) {
                return $b['weight'] <=> $a['weight'];
            }
            
            // Tier 3: Volume Check (Larger volume first)
            $volA = $a['w'] * $a['h'] * $a['d'];
            $volB = $b['w'] * $b['h'] * $b['d'];
            if ($volA !== $volB) {
                return $volB <=> $volA;
            }
            
            // Tier 4: Footprint Area Check (Wider items first for stable foundation)
            $areaA = $a['w'] * $a['d'];
            $areaB = $b['w'] * $b['d'];
            return $areaB <=> $areaA;
        });

        $packedContainers = [];
        $unpackedItems = [];

        // Initialize first container
        $currentContainerNum = 1;
        $packedBoxes = []; // Boxes packed in current container: ['x', 'y', 'z', 'w', 'h', 'd', ...]
        $currentWeight = 0.0;

        foreach ($itemsToPack as $item) {
            $placed = false;

            // Check if adding this item exceeds the weight limit of the container
            if ($currentWeight + $item['weight'] > $maxWeight) {
                if ($multiContainer) {
                    // Save current container data and open a new one
                    $packedContainers[] = [
                        'container_num' => $currentContainerNum,
                        'items' => $packedBoxes,
                        'total_weight' => $currentWeight,
                        'total_volume' => $this->calculateTotalVolume($packedBoxes),
                        'weight_utilization' => ($currentWeight / $maxWeight) * 100,
                        'volume_utilization' => ($this->calculateTotalVolume($packedBoxes) / ($cW * $cH * $cD)) * 100,
                    ];
                    $currentContainerNum++;
                    $packedBoxes = [];
                    $currentWeight = 0.0;
                } else {
                    $unpackedItems[] = $item;
                    continue;
                }
            }

            // Find position in current container using Bottom-Left-Fill search
            // We search coordinates on X, Y, Z axes
            // To make it efficient, we check positions on the floor and on top of already placed items
            $possibleCoords = [[0, 0, 0]];
            foreach ($packedBoxes as $pb) {
                // Potential positions are next to existing boxes
                $possibleCoords[] = [$pb['x'] + $pb['w'], $pb['y'], $pb['z']];
                $possibleCoords[] = [$pb['x'], $pb['y'] + $pb['h'], $pb['z']];
                $possibleCoords[] = [$pb['x'], $pb['y'], $pb['z'] + $pb['d']];
            }

            // Sort coordinates to prioritize bottom (low Y), back (low Z), and left (low X)
            usort($possibleCoords, function ($a, $b) {
                if ($a[1] !== $b[1]) return $a[1] <=> $b[1]; // y axis (height)
                if ($a[2] !== $b[2]) return $a[2] <=> $b[2]; // z axis (depth)
                return $a[0] <=> $b[0]; // x axis (width/length)
            });

            // Try to place the item at one of the possible coordinates, testing orientations
            foreach ($possibleCoords as $coord) {
                [$x, $y, $z] = $coord;

                // Try different orientations of the box
                // For fragile items, we might want to keep the height fixed, but we'll allow standard orientations for others.
                $orientations = [
                    [$item['w'], $item['h'], $item['d']], // default
                    [$item['d'], $item['h'], $item['w']], // rotated Y
                ];

                if (!$item['fragile']) {
                    // Non-fragile items can be rotated in 3D fully
                    $orientations[] = [$item['w'], $item['d'], $item['h']];
                    $orientations[] = [$item['h'], $item['w'], $item['d']];
                    $orientations[] = [$item['h'], $item['d'], $item['w']];
                    $orientations[] = [$item['d'], $item['w'], $item['h']];
                }

                foreach ($orientations as $orient) {
                    [$w, $h, $d] = $orient;

                    // 1. Check if exceeds container boundaries
                    if ($x + $w > $cW || $y + $h > $cH || $z + $d > $cD) {
                        continue;
                    }

                    // 2. Check overlap with already packed boxes
                    $overlap = false;
                    foreach ($packedBoxes as $pb) {
                        if ($this->checkOverlap($x, $y, $z, $w, $h, $d, $pb['x'], $pb['y'], $pb['z'], $pb['w'], $pb['h'], $pb['d'])) {
                            $overlap = true;
                            break;
                        }
                    }
                    if ($overlap) {
                        continue;
                    }

                    // 3. Check stability: Must be on the floor (y == 0) or supported by boxes underneath
                    if ($y > 0) {
                        $supported = false;
                        $supportArea = 0.0;
                        $requiredArea = $w * $d;

                        // Check support from boxes underneath
                        foreach ($packedBoxes as $pb) {
                            // Check if pb is directly underneath the new box
                            if (abs(($pb['y'] + $pb['h']) - $y) < 0.1) {
                                // Calculate overlapping footprint area on X-Z plane
                                $overlapW = max(0, min($x + $w, $pb['x'] + $pb['w']) - max($x, $pb['x']));
                                $overlapD = max(0, min($z + $d, $pb['z'] + $pb['d']) - max($z, $pb['z']));
                                $overlapArea = $overlapW * $overlapD;

                                if ($overlapArea > 0) {
                                    // If the box underneath is fragile, we cannot stack on top of it!
                                    if ($pb['fragile']) {
                                        $supported = false;
                                        break;
                                        continue 3; // Try next orientation or coordinate
                                    }

                                    // Check stack limit of the box underneath
                                    $boxesOnTop = $this->countStackedOnTop($pb, $packedBoxes);
                                    if ($boxesOnTop >= $pb['max_stack']) {
                                        $supported = false;
                                        break;
                                        continue 3;
                                    }

                                    $supportArea += $overlapArea;
                                }
                            }
                        }

                        // Require at least 50% of the box bottom to be supported
                        if ($supportArea < $requiredArea * 0.5) {
                            continue;
                        }
                    }

                    // If all checks pass, place the box!
                    $packedBoxes[] = [
                        'id' => $item['id'],
                        'nama_barang' => $item['nama_barang'],
                        'x' => $x,
                        'y' => $y,
                        'z' => $z,
                        'w' => $w,
                        'h' => $h,
                        'd' => $d,
                        'weight' => $item['weight'],
                        'warna' => $item['warna'],
                        'jenis_barang' => $item['jenis_barang'],
                        'kategori' => $item['kategori'],
                        'fragile' => $item['fragile'],
                        'max_stack' => $item['max_stack'],
                    ];
                    $currentWeight += $item['weight'];
                    $placed = true;
                    break 2; // Break coordinate & orientation loops, proceed to next item
                }
            }

            // If the item couldn't be placed in the current container
            if (!$placed) {
                if ($multiContainer) {
                    // Save current container data and open a new one
                    $packedContainers[] = [
                        'container_num' => $currentContainerNum,
                        'items' => $packedBoxes,
                        'total_weight' => $currentWeight,
                        'total_volume' => $this->calculateTotalVolume($packedBoxes),
                        'weight_utilization' => ($currentWeight / $maxWeight) * 100,
                        'volume_utilization' => ($this->calculateTotalVolume($packedBoxes) / ($cW * $cH * $cD)) * 100,
                    ];
                    $currentContainerNum++;

                    // Try to place it in the newly opened container
                    $packedBoxes = [
                        [
                            'id' => $item['id'],
                            'nama_barang' => $item['nama_barang'],
                            'x' => 0.0,
                            'y' => 0.0,
                            'z' => 0.0,
                            'w' => $item['w'],
                            'h' => $item['h'],
                            'd' => $item['d'],
                            'weight' => $item['weight'],
                            'warna' => $item['warna'],
                            'jenis_barang' => $item['jenis_barang'],
                            'kategori' => $item['kategori'],
                            'fragile' => $item['fragile'],
                            'max_stack' => $item['max_stack'],
                        ]
                    ];
                    $currentWeight = $item['weight'];
                } else {
                    $unpackedItems[] = $item;
                }
            }
        }

        // Save the last container
        if (!empty($packedBoxes) || empty($packedContainers)) {
            $packedContainers[] = [
                'container_num' => $currentContainerNum,
                'items' => $packedBoxes,
                'total_weight' => $currentWeight,
                'total_volume' => $this->calculateTotalVolume($packedBoxes),
                'weight_utilization' => ($currentWeight / $maxWeight) * 100,
                'volume_utilization' => ($this->calculateTotalVolume($packedBoxes) / ($cW * $cH * $cD)) * 100,
            ];
        }

        return [
            'container_type' => $container,
            'packed_containers' => $packedContainers,
            'unpacked_items' => $unpackedItems,
        ];
    }

    /**
     * Check if two 3D boxes overlap.
     */
    private function checkOverlap($x1, $y1, $z1, $w1, $h1, $d1, $x2, $y2, $z2, $w2, $h2, $d2): bool
    {
        return $x1 < $x2 + $w2 && $x1 + $w1 > $x2 &&
               $y1 < $y2 + $h2 && $y1 + $h1 > $y2 &&
               $z1 < $z2 + $d2 && $z1 + $d1 > $z2;
    }

    /**
     * Calculate total volume of packed boxes.
     */
    private function calculateTotalVolume(array $boxes): float
    {
        $vol = 0.0;
        foreach ($boxes as $b) {
            $vol += $b['w'] * $b['h'] * $b['d'];
        }
        return $vol;
    }

    /**
     * Count how many boxes are stacked on top of a given box.
     */
    private function countStackedOnTop(array $box, array $allBoxes): int
    {
        $count = 0;
        foreach ($allBoxes as $b) {
            if (abs($b['y'] - ($box['y'] + $box['h'])) < 0.1) {
                // Check if overlapping footprint
                $overlapW = max(0, min($b['x'] + $b['w'], $box['x'] + $box['w']) - max($b['x'], $box['x']));
                $overlapD = max(0, min($b['z'] + $b['d'], $box['z'] + $box['d']) - max($b['z'], $box['z']));
                if ($overlapW * $overlapD > 0) {
                    $count += 1 + $this->countStackedOnTop($b, $allBoxes);
                }
            }
        }
        return $count;
    }
}
