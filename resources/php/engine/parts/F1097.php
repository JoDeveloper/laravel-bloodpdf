<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1097 {
public static function run($l0, $l1) {
$l2 = 0;
$t0 = $l0 & 255;
if ($t0 === 0) { goto B8; } elseif ($t0 === 1) { goto B6; } elseif ($t0 === 2) { goto B5; } elseif ($t0 === 3) { goto B7; } else { goto B1; }
B8:
$l2 = 0;
$t1 = $l1 & 255;
if ($t1 === 0) { goto B2; } elseif ($t1 === 1) { goto B1; } elseif ($t1 === 2) { goto B1; } elseif ($t1 === 3) { goto B4; } else { goto B1; }
B7:
$l2 = 2;
$t2 = $l1 & 255;
if ($t2 === 0) { goto B2; } elseif ($t2 === 1) { goto B1; } elseif ($t2 === 2) { goto B1; } elseif ($t2 === 3) { goto B3; } else { goto B1; }
B6:
if (((($l1 & 255) !== 1))) { goto B1; }
$s0 = 4;
return $s0;
B5:
if (((($l1 & 255) !== 2))) { goto B1; }
$s0 = 5;
return $s0;
B4:
$s0 = 1;
return $s0;
B3:
$l2 = 3;
B2:
$s0 = $l2;
return $s0;
B1:
return ((($l1 & 255) << (16 & 63)) | (($l0 & 255) << (8 & 63))) | 6;
}
}
