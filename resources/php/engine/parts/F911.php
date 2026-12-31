<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F911 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$t0 = __loadI328U($l1);
$l2 = $t0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = __loadI328U($l0);
$t2 = $t1;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 7; } else { break 1; }
} while (false);
$t3 = $l2 & 255;
if ($t3) { break 7; }
$t4 = __loadF64($l0 + 8);
$t5 = __loadF64($l1 + 8);
$t6 = __loadF64($l0 + 16);
$t7 = __loadF64($l1 + 16);
$t8 = __loadF64($l0 + 32);
$t9 = __loadF64($l1 + 32);
$t10 = __loadF64($l0 + 24);
$t11 = __loadF64($l1 + 24);
$s0 = (int)((((((int)(($t4 == $t5))) | ((((int)(($t6 == $t7))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t8 == $t9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t10 == $t11))) << (2 & 31)) & 0xFFFFFFFF))) === 15));
return $s0;
} while (false);
$t12 = (($l2 & 255) !== 1);
if ($t12) { break 6; }
$t13 = __loadF64($l0 + 8);
$t14 = __loadF64($l1 + 8);
$t15 = __loadF64($l0 + 16);
$t16 = __loadF64($l1 + 16);
$s0 = ((int)(($t13 == $t14))) & ((int)(($t15 == $t16)));
return $s0;
} while (false);
$t17 = __loadF64($l0 + 8);
$t18 = __loadF64($l1 + 8);
$s0 = ((int)((($l2 & 255) === 2))) & ((int)(($t17 == $t18)));
return $s0;
} while (false);
$t19 = (($l2 & 255) !== 3);
if ($t19) { break 4; }
$t20 = __loadF64($l0 + 8);
$t21 = __loadF64($l1 + 8);
$t22 = __loadF64($l0 + 16);
$t23 = __loadF64($l1 + 16);
$s0 = ((int)(($t20 == $t21))) & ((int)(($t22 == $t23)));
return $s0;
} while (false);
$t24 = __loadF64($l0 + 8);
$t25 = __loadF64($l1 + 8);
$s0 = ((int)((($l2 & 255) === 4))) & ((int)(($t24 == $t25)));
return $s0;
} while (false);
$t26 = __loadF64($l0 + 8);
$t27 = __loadF64($l1 + 8);
$s0 = ((int)((($l2 & 255) === 5))) & ((int)(($t26 == $t27)));
return $s0;
} while (false);
$t28 = (($l2 & 255) === 6);
if ($t28) { break 2; }
} while (false);
$s0 = 0;
return $s0;
} while (false);
$t29 = __loadF64($l0 + 40);
$t30 = __loadF64($l1 + 40);
$t31 = __loadF64($l0 + 48);
$t32 = __loadF64($l1 + 48);
$t33 = __loadF64($l0 + 8);
$t34 = __loadF64($l1 + 8);
$t35 = __loadF64($l0 + 16);
$t36 = __loadF64($l1 + 16);
$t37 = __loadF64($l0 + 32);
$t38 = __loadF64($l1 + 32);
$t39 = __loadF64($l0 + 24);
$t40 = __loadF64($l1 + 24);
return (((int)(($t29 == $t30))) & ((int)(($t31 == $t32)))) & ((int)((((((int)(($t33 == $t34))) | ((((int)(($t35 == $t36))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t37 == $t38))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t39 == $t40))) << (2 & 31)) & 0xFFFFFFFF))) === 15)));
}
}
