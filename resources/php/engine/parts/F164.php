<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F164 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F59::run(($l4 + 48) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l4 + 64);
$l5 = $t0;
__storeI64($l4 + 216, $l5);
$t1 = __loadI64($l4 + 56);
$l6 = $t1;
__storeI64($l4 + 208, $l6);
$t2 = __loadI64($l4 + 48);
__storeI64($l4 + 200, $t2);
F60::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF);
$t3 = __loadI64($l4 + 40);
$l7 = $t3;
__storeI64($l4 + 192, $l7);
$t4 = __loadI64($l4 + 32);
$l8 = $t4;
__storeI64($l4 + 184, $l8);
$t5 = __loadI32($l4 + 28);
__storeI32($l4 + 180, $t5);
$t6 = __loadI32($l4 + 24);
$l9 = $t6;
__storeI32($l4 + 176, $l9);
$l10 = ($l0 + 8) & 0xFFFFFFFF;
$l11 = (int)(($l7 < -6917529027641081856));
$l9 = ($l11) ? (($l4 + 176) & 0xFFFFFFFF) : $l9;
do {
do {
$l8 = ($l11) ? ((__shru64($l7, 56)) & 31) : $l8;
$t7 = ($l8 !== 11);
if ($t7) { break 1; }
do {
$t8 = F20::run($l9, 264108, 11);
$t9 = $t8;
if ($t9) { break 1; }
do {
$t10 = ($l7 < 1);
if ($t10) { break 1; }
F61::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
do {
$t11 = ($l5 < 1);
if ($t11) { break 1; }
F61::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
__storeI64($l10, 0);
__storeI328($l0 + 24, 5);
__storeI64($l10 + 8, 0);
__storeI328($l0, 1);
break 3;
} while (false);
do {
$t12 = F20::run($l9, 264084, 11);
$t13 = $t12;
if ($t13) { break 1; }
do {
$t14 = ($l7 < 1);
if ($t14) { break 1; }
F61::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
do {
$t15 = ($l5 < 1);
if ($t15) { break 1; }
F61::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
__storeI64($l10, 0);
__storeI328($l0 + 24, 6);
__storeI64($l10 + 8, 0);
__storeI328($l0, 1);
break 3;
} while (false);
$t16 = F20::run($l9, 264096, 11);
$t17 = $t16;
if ($t17) { break 1; }
do {
$t18 = ($l7 < 1);
if ($t18) { break 1; }
F61::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
do {
$t19 = ($l5 < 1);
if ($t19) { break 1; }
F61::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
__storeI64($l10, 0);
__storeI328($l0 + 24, 7);
__storeI64($l10 + 8, 0);
__storeI328($l0, 1);
break 2;
} while (false);
__storeI64($l4 + 112, 0);
__storeI64($l4 + 104, 12);
__storeI32($l4 + 100, 0);
__storeI32($l4 + 96, 302400);
do {
do {
do {
do {
do {
$t20 = F165::run(($l4 + 176) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF);
$t21 = (($t20 & 1) === 0);
if ($t21) { break 1; }
__storeI64($l4 + 88, 0);
__storeI64($l4 + 80, 1);
__storeI32($l4 + 76, 0);
__storeI32($l4 + 72, 302356);
$t22 = F76::run(($l4 + 176) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$t23 = (($t22 & 1) === 0);
if ($t23) { break 3; }
do {
$t24 = ($l7 < 1);
if ($t24) { break 1; }
F61::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$l7 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l6;
$l8 = __add64($l7, -1);
$t25 = __ltu64($l7, $l8);
if ($t25) { break 2; }
F78::run($l4, ($l4 + 200) & 0xFFFFFFFF, 12, $l8);
$t26 = __loadI64($l4 + 16);
$l7 = $t26;
__storeI64($l4 + 168, $l7);
$t27 = __loadI64($l4 + 8);
__storeI64($l4 + 160, $t27);
$t28 = __loadI64($l4);
__storeI64($l4 + 152, $t28);
do {
$t29 = ($l5 < 1);
if ($t29) { break 1; }
F61::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
F82::run(($l4 + 120) & 0xFFFFFFFF, ($l4 + 152) & 0xFFFFFFFF, $l2);
do {
$t30 = ($l7 < 1);
if ($t30) { break 1; }
F61::run(($l4 + 152) & 0xFFFFFFFF);
} while (false);
do {
$t31 = __loadI328U($l4 + 120);
$t32 = ($t31 !== 1);
if ($t32) { break 1; }
$t33 = __loadF64($l4 + 136);
$l12 = $t33;
$t34 = __loadF64($l4 + 128);
$l13 = $t34;
do {
do {
do {
$t35 = __loadI328U($l4 + 144);
$t36 = ($t35 + 4294967295) & 0xFFFFFFFF;
if ($t36 === 0) { break 1; } elseif ($t36 === 1) { break 2; } elseif ($t36 === 2) { break 3; } else { break 4; }
} while (false);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l13);
__storeI328($l0 + 24, 8);
__storeI328($l0, 1);
break 9;
} while (false);
__storeF64($l0 + 16, $l12);
__storeI64($l0 + 8, 0);
__storeI328($l0 + 24, 8);
__storeI328($l0, 1);
break 8;
} while (false);
__storeF64($l0 + 16, $l12);
__storeF64($l0 + 8, $l13);
__storeI328($l0 + 24, 8);
__storeI328($l0, 1);
break 7;
} while (false);
__storeI328($l0, 0);
break 6;
} while (false);
$t37 = ($l5 < 1);
if ($t37) { break 4; }
break 3;
} while (false);
F38::run(1865560585, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t38 = ($l5 < 1);
if ($t38) { break 2; }
} while (false);
F61::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
do {
do {
$t39 = (($l3 & 1) === 0);
if ($t39) { break 1; }
$l11 = 0;
do {
$t40 = ($l8 !== 7);
if ($t40) { break 1; }
$t41 = F20::run($l9, 264112, 7);
$l11 = (int)(($t41 === 0));
} while (false);
do {
$t42 = ($l7 < 1);
if ($t42) { break 1; }
F61::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$t43 = ($l11 === 0);
if ($t43) { break 2; }
__storeI64($l10, 0);
__storeI328($l0 + 24, 9);
__storeI64($l10 + 8, 0);
__storeI328($l0, 1);
break 3;
} while (false);
$t44 = ($l7 < 1);
if ($t44) { break 1; }
F61::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
F82::run($l0, $l1, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
}
}
