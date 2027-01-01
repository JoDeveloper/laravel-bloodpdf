<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F743 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 496) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l1 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3152, $t0);
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3160, $t1);
do {
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
$t3 = (((int)(($l3 > (0.0)))) === 0);
if ($t3) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
do {
$t6 = F414::run($l0);
$t7 = (((int)(($l3 > ($t6 + (0.02))))) === 0);
if ($t7) { break 1; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = $t8 & 1;
if ($t9) { break 1; }
F417::run($l0);
} while (false);
__storeI328($l0 + 3254, 0);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $t10 + $l3);
} while (false);
do {
if (($addr = $l1 + 260) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = ($t11 !== 1);
if ($t12) { break 1; }
if (($addr = $l1 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t13;
$l5 = $l4;
do {
if (($addr = $l1 + 261) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = ($t14 !== 1);
if ($t15) { break 1; }
F744::run(($l2 + 8) & 0xFFFFFFFF, ($l0 + 3000) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = $t16;
if ($t17) { break 1; }
__copy($__bloodpdfEngineM, ($l2 + 256) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF, 240);
if (($addr = $l2 + 484) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t18;
$l5 = (($l5 > $l4)) ? $l5 : $l4;
F745::run(($l2 + 256) & 0xFFFFFFFF);
break 2;
} while (false);
$l5 = $l4;
} while (false);
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t23;
if (($addr = $l1 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 257) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 259) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
F746::run($l0, $l1, $t19, $l4, $t20, $t21, (($l6 === 0)) ? 1298688 : $t22, $l6, $t24, $l3, $t25, $t26, $t27, $l5);
} while (false);
do {
if (($addr = $l1 + 263) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$t29 = ($t28 !== 1);
if ($t29) { break 1; }
if (($addr = $l1 + 252) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 3216, $t30);
if (($addr = $l1 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3176, $t31);
if (($addr = $l1 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3184, $t32);
} while (false);
if (($addr = $l1 + 262) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t33;
F747::run($l1);
do {
$t34 = ($l4 !== 1);
if ($t34) { break 1; }
if (($addr = $l0 + 3232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t35;
$t36 = ($l1 === 0);
if ($t36) { break 1; }
__storeI32($l0 + 3232, ($l1 + 4294967295) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 496) & 0xFFFFFFFF;
}
}
