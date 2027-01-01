<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F255 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l2 = 0.0;
do {
do {
do {
do {
do {
$t0 = __loadI328U($l0 + 16);
$t1 = $t0;
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 4; } elseif ($t1 === 6) { break 4; } elseif ($t1 === 7) { break 4; } elseif ($t1 === 8) { break 4; } elseif ($t1 === 9) { break 4; } elseif ($t1 === 10) { break 4; } else { break 4; }
} while (false);
$t2 = __loadF64($l0);
$s0 = $t2;
return $s0;
} while (false);
$l2 = 0.0;
$t3 = ($l1 < (0.0));
if ($t3) { break 2; }
$t4 = __loadF64($l0 + 8);
$s0 = $l1 * (__fdiv($t4, (100.0)));
return $s0;
} while (false);
$t5 = __loadF64($l0 + 8);
$l2 = $t5;
$t6 = (((int)(($l1 < (0.0)))) === 0);
if ($t6) { break 2; }
$t7 = __loadF64($l0);
$l2 = (($l2 == (0.0))) ? $t7 : (0.0);
} while (false);
$s0 = $l2;
return $s0;
} while (false);
$t8 = __loadF64($l0);
return $t8 + ($l1 * (__fdiv($l2, (100.0))));
}
}
