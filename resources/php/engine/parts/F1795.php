<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1795 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F59::run(($l4 + 88) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l4 + 104);
$l5 = $t0;
__storeI64($l4 + 176, $l5);
$t1 = __loadI64($l4 + 96);
__storeI64($l4 + 168, $t1);
$t2 = __loadI64($l4 + 88);
__storeI64($l4 + 160, $t2);
F60::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 160) & 0xFFFFFFFF);
$t3 = __loadI64($l4 + 80);
$l6 = $t3;
$t4 = __loadI64($l4 + 72);
$l7 = $t4;
$t5 = __loadI32($l4 + 68);
$l8 = $t5;
$t6 = __loadI32($l4 + 64);
$l9 = $t6;
do {
$t7 = ($l5 < 1);
if ($t7) { break 1; }
F61::run(($l4 + 160) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 232, $l6);
__storeI64($l4 + 224, $l7);
__storeI32($l4 + 220, $l8);
__storeI32($l4 + 216, $l9);
do {
do {
do {
do {
do {
do {
$t8 = (($l2 & 1) === 0);
if ($t8) { break 1; }
__storeI64($l4 + 152, 0);
__storeI64($l4 + 144, 1);
__storeI32($l4 + 140, 0);
__storeI32($l4 + 136, 302843);
$t9 = F76::run(($l4 + 216) & 0xFFFFFFFF, ($l4 + 136) & 0xFFFFFFFF);
$t10 = (($t9 & 1) === 0);
if ($t10) { break 2; }
$l6 = (($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $l7;
$l7 = __add64($l6, -1);
$t11 = __ltu64($l6, $l7);
if ($t11) { break 6; }
F78::run(($l4 + 40) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF, 0, $l7);
$t12 = __loadI64($l4 + 56);
$l6 = $t12;
__storeI64($l4 + 128, $l6);
$t13 = __loadI64($l4 + 48);
__storeI64($l4 + 120, $t13);
$t14 = __loadI64($l4 + 40);
__storeI64($l4 + 112, $t14);
F77::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 112) & 0xFFFFFFFF);
$t15 = __loadI64($l4 + 32);
$l5 = $t15;
$t16 = __loadI64($l4 + 24);
$l7 = $t16;
do {
$t17 = ($l6 < 1);
if ($t17) { break 1; }
F61::run(($l4 + 112) & 0xFFFFFFFF);
} while (false);
$t18 = ($l7 !== 1);
if ($t18) { break 2; }
$l10 = \unpack('e', \pack('q', $l5))[1];
do {
$t19 = __loadI64($l4 + 232);
$t20 = ($t19 < 1);
if ($t20) { break 1; }
F61::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, __fdiv($l10, (100.0)));
break 4;
} while (false);
do {
$t21 = ($l6 < 1);
if ($t21) { break 1; }
F61::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
F82::run(($l4 + 184) & 0xFFFFFFFF, $l1, $l3);
$l1 = 0;
$t22 = __loadI328U($l4 + 184);
$t23 = ($t22 !== 1);
if ($t23) { break 4; }
$t24 = __loadI328U($l4 + 208);
$t25 = $t24;
if ($t25 === 0) { break 4; } elseif ($t25 === 1) { break 2; } elseif ($t25 === 2) { break 2; } elseif ($t25 === 3) { break 2; } elseif ($t25 === 4) { break 4; } else { break 2; }
} while (false);
F81::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
do {
$t26 = __loadI64($l4 + 8);
$t27 = ($t26 !== 1);
if ($t27) { break 1; }
$t28 = __loadF64($l4 + 16);
$l10 = $t28;
do {
$t29 = __loadI64($l4 + 232);
$t30 = ($t29 < 1);
if ($t30) { break 1; }
F61::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, __fdiv($l10, (360.0)));
break 3;
} while (false);
$l2 = 0;
do {
$t31 = __loadI64($l4 + 232);
$l6 = $t31;
$t32 = __loadI64($l4 + 224);
$l1 = (int)(($l6 < -6917529027641081856));
$t33 = ((($l1) ? ((__shru64($l6, 56)) & 31) : $t32) !== 1);
if ($t33) { break 1; }
$t34 = __loadI32($l4 + 216);
$t35 = __loadI328U((($l1) ? (($l4 + 216) & 0xFFFFFFFF) : $t34));
$l2 = (int)(($t35 === 48));
} while (false);
do {
$t36 = ($l6 < 1);
if ($t36) { break 1; }
F61::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
$t37 = ($l2 === 0);
if ($t37) { break 3; }
$l1 = ($l0 + 8) & 0xFFFFFFFF;
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
break 2;
} while (false);
$t38 = __loadF64($l4 + 200);
$l10 = $t38;
$t39 = __loadF64($l4 + 192);
__storeF64($l0 + 16, $t39);
__storeF64($l0 + 8, __fdiv($l10, (100.0)));
} while (false);
$l1 = 1;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 240) & 0xFFFFFFFF;
return;
} while (false);
F38::run(1825100748, 18);
throw new \RuntimeException('wasm trap: unreachable');
}
}
