<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1405 {
public static function run($l0, $l1) {
$l2 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0 & 255;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 3; } elseif ($t0 === 2) { break 4; } elseif ($t0 === 3) { break 2; } else { break 8; }
} while (false);
$l2 = 0;
$t1 = $l1 & 255;
if ($t1 === 0) { break 6; } elseif ($t1 === 1) { break 7; } elseif ($t1 === 2) { break 7; } elseif ($t1 === 3) { break 4; } else { break 7; }
} while (false);
$l2 = 2;
$t2 = $l1 & 255;
if ($t2 === 0) { break 5; } elseif ($t2 === 1) { break 6; } elseif ($t2 === 2) { break 6; } elseif ($t2 === 3) { break 4; } else { break 6; }
} while (false);
$t3 = (($l1 & 255) !== 1);
if ($t3) { break 5; }
$s0 = 4;
return $s0;
} while (false);
$t4 = (($l1 & 255) !== 2);
if ($t4) { break 4; }
$s0 = 5;
return $s0;
} while (false);
$s0 = 1;
return $s0;
} while (false);
$l2 = 3;
} while (false);
$s0 = $l2;
return $s0;
} while (false);
return ((($l1 & 255) << (16 & 63)) | (($l0 & 255) << (8 & 63))) | 6;
}
}
