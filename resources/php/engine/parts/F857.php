<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F857 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = 0;
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = (((int)(($l1 === 0))) === 0);
if ($t1) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l6 = ($l2 + $l5) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l7 = ($l0 + $l5) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3 === 0) { break 2; } elseif ($t3 === 1) { break 3; } elseif ($t3 === 2) { break 4; } elseif ($t3 === 3) { break 5; } elseif ($t3 === 4) { break 6; } elseif ($t3 === 5) { break 7; } elseif ($t3 === 6) { break 8; } elseif ($t3 === 7) { break 9; } elseif ($t3 === 8) { break 10; } elseif ($t3 === 9) { break 1; } else { break 2; }
} while (false);
$l4 = 0;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 !== 9);
if ($t5) { break 12; }
$t6 = __loadF64((($l7 + 8) & 0xFFFFFFFF));
$t7 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$t8 = ($t6 != $t7);
if ($t8) { break 12; }
$t9 = __loadF64((($l7 + 16) & 0xFFFFFFFF));
$t10 = __loadF64((($l6 + 16) & 0xFFFFFFFF));
$t11 = ($t9 != $t10);
if ($t11) { break 12; }
$t12 = __loadF64((($l7 + 24) & 0xFFFFFFFF));
$t13 = __loadF64((($l6 + 24) & 0xFFFFFFFF));
$t14 = ($t12 != $t13);
if ($t14) { break 12; }
$t15 = __loadI32((($l7 + 32) & 0xFFFFFFFF));
$l7 = $t15;
$t16 = __loadI32((($l6 + 32) & 0xFFFFFFFF));
$l6 = $t16;
$t17 = (($l7 & 255) !== ($l6 & 255));
if ($t17) { break 12; }
$t18 = ((($l7 >> (8 & 31)) & 255) !== (($l6 >> (8 & 31)) & 255));
if ($t18) { break 12; }
$t19 = ((($l7 >> (16 & 31)) & 255) !== (($l6 >> (16 & 31)) & 255));
if ($t19) { break 12; }
$t20 = (($l7 ^ $l6) < 16777216);
if ($t20) { break 10; }
break 12;
} while (false);
$l4 = 0;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$t22 = $t21;
if ($t22) { break 11; }
$t23 = __loadF64((($l7 + 8) & 0xFFFFFFFF));
$t24 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$t25 = ($t23 != $t24);
if ($t25) { break 11; }
break 9;
} while (false);
$l4 = 0;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$t27 = ($t26 !== 1);
if ($t27) { break 10; }
$t28 = __loadF64((($l7 + 8) & 0xFFFFFFFF));
$t29 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$t30 = ($t28 != $t29);
if ($t30) { break 10; }
break 8;
} while (false);
$l4 = 0;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$t32 = ($t31 !== 2);
if ($t32) { break 9; }
$t33 = __loadF64((($l7 + 8) & 0xFFFFFFFF));
$t34 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$t35 = ($t33 != $t34);
if ($t35) { break 9; }
break 7;
} while (false);
$l4 = 0;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = ($t36 !== 3);
if ($t37) { break 8; }
$t38 = __loadF64((($l7 + 8) & 0xFFFFFFFF));
$t39 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$t40 = ($t38 != $t39);
if ($t40) { break 8; }
break 6;
} while (false);
$l4 = 0;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
$t42 = ($t41 !== 4);
if ($t42) { break 7; }
$t43 = __loadF64((($l7 + 8) & 0xFFFFFFFF));
$t44 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$t45 = ($t43 != $t44);
if ($t45) { break 7; }
break 5;
} while (false);
$l4 = 0;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
$t47 = ($t46 !== 5);
if ($t47) { break 6; }
$t48 = __loadF64((($l7 + 8) & 0xFFFFFFFF));
$t49 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$t50 = ($t48 != $t49);
if ($t50) { break 6; }
break 4;
} while (false);
$l4 = 0;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t51 = \ord($__bloodpdfEngineM[$addr]);
$t52 = ($t51 !== 6);
if ($t52) { break 5; }
$t53 = __loadF64((($l7 + 8) & 0xFFFFFFFF));
$t54 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$t55 = ($t53 != $t54);
if ($t55) { break 5; }
break 3;
} while (false);
$l4 = 0;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t56 = \ord($__bloodpdfEngineM[$addr]);
$t57 = ($t56 !== 7);
if ($t57) { break 4; }
$t58 = __loadF64((($l7 + 8) & 0xFFFFFFFF));
$t59 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$t60 = ($t58 != $t59);
if ($t60) { break 4; }
break 2;
} while (false);
$l4 = 0;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t61 = \ord($__bloodpdfEngineM[$addr]);
$t62 = ($t61 !== 8);
if ($t62) { break 3; }
$t63 = __loadF64((($l7 + 8) & 0xFFFFFFFF));
$t64 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$t65 = ($t63 != $t64);
if ($t65) { break 3; }
} while (false);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l5 = ($l5 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return $l4;
}
}
