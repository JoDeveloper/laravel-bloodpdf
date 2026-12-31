<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2128 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = __ltu64($l1, $l3);
if ($t0) { break 1; }
F2129::run(($l4 + 16) & 0xFFFFFFFF, $l2, $l3, 0);
$t1 = __loadI64($l4 + 24);
$l5 = $t1;
$t2 = __loadI64($l4 + 16);
$l6 = $t2;
F2129::run($l4, $l2, $l3, 1);
$l7 = __sub64($l1, $l3);
$t3 = __loadI64($l4);
$l8 = $t3;
$l9 = (__ltu64($l8, $l6)) ? $l6 : $l8;
$l10 = __sub64($l3, $l9);
do {
$t4 = __loadI64($l4 + 8);
$l5 = (__ltu64($l6, $l8)) ? $t4 : $l5;
$t5 = !__ltu64($l9, $l5);
if ($t5) { break 1; }
$t6 = __ltu64($l10, $l5);
if ($t6) { break 1; }
do {
$t7 = __ltu64($l3, $l9);
if ($t7) { break 1; }
do {
$l6 = __add64($l5, $l9);
$t8 = __ltu64($l6, $l5);
if ($t8) { break 1; }
$t9 = __ltu64($l3, $l6);
if ($t9) { break 1; }
$t10 = F2106::run($l2, $l9, ($l2 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l9);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 3; }
$l11 = __add64($l9, -1);
$l12 = __sub64(1, $l9);
$l13 = __sub64($l3, $l5);
$l14 = ((((($l9 & 0xFFFFFFFF)) + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l8 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = (__ltu64($l8, $l9)) ? $l9 : $l8;
$l15 = ($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = ($l0 + (((__add64($l10, $l6)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t12 = __ltu64($l6, $l3);
if ($t12) { break 1; }
$l15 = ($l0 + (((__add64($l11, $l10)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = $l14;
$l6 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t13 = __ltu64($l8, $l6);
if ($t13) { break 1; }
$l1 = $l10;
break 12;
} while (false);
$t14 = !__ltu64((__add64((__add64($l10, $l6)), -1)), $l1);
if ($t14) { break 2; }
$l6 = __add64($l6, -1);
$t15 = __loadI328U($l15);
$l17 = $t15;
$t16 = __loadI328U($l16);
$l18 = $t16;
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
$l16 = ($l16 + 4294967295) & 0xFFFFFFFF;
$t17 = ($l18 === $l17);
if ($t17) { continue 1; }
break;
}
$l8 = $l13;
$l6 = $l5;
$t18 = __ltu64((__sub64($l7, $l10)), $l5);
if ($t18) { break 10; }
break 4;
} while (false);
F41::run(888634291, 147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = !__ltu64((__add64($l10, $l6)), $l1);
if ($t19) { break 3; }
do {
$t20 = __loadI328U($l15);
$t21 = __loadI328U($l16);
$t22 = ($t20 !== $t21);
if ($t22) { break 1; }
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 2;
} while (false);
break;
}
$l8 = 0;
$l6 = __add64($l6, $l12);
$t23 = __ltu64((__sub64($l7, $l10)), $l6);
if ($t23) { break 7; }
} while (false);
$l10 = __add64($l6, $l10);
continue 2;
} while (false);
break;
}
F41::run(888634291, 90);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(888634291, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(888634291, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __add64($l9, -1);
$l18 = ($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = ($l18 + 4294967295) & 0xFFFFFFFF;
$l5 = __add64(((__ltu64($l10, $l9)) ? $l9 : $l10), 1);
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ($l0 + (((__add64($l9, $l10)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = $l18;
$l6 = $l9;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t24 = __ltu64($l6, $l3);
if ($t24) { break 1; }
$l15 = ($l0 + (((__add64($l8, $l10)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = $l14;
$l6 = $l9;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t25 = (((int)(($l6 === 0))) === 0);
if ($t25) { break 1; }
$l1 = $l10;
break 10;
} while (false);
$t26 = !__ltu64($l8, $l3);
if ($t26) { break 2; }
$t27 = !__ltu64((__add64((__add64($l10, $l6)), -1)), $l1);
if ($t27) { break 3; }
$l6 = __add64($l6, -1);
$t28 = __loadI328U($l15);
$l2 = $t28;
$t29 = __loadI328U($l16);
$l17 = $t29;
$l16 = ($l16 + 4294967295) & 0xFFFFFFFF;
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
$t30 = ($l17 === $l2);
if ($t30) { continue 1; }
break;
}
$l6 = $l5;
$t31 = __ltu64((__sub64($l7, $l10)), $l5);
if ($t31) { break 8; }
break 5;
} while (false);
F41::run(888634291, 265);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(888634291, 270);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = !__ltu64((__add64($l10, $l6)), $l1);
if ($t32) { break 3; }
do {
$t33 = __loadI328U($l16);
$t34 = __loadI328U($l15);
$t35 = ($t33 !== $t34);
if ($t35) { break 1; }
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 2;
} while (false);
break;
}
$l6 = __sub64($l6, $l9);
$t36 = !__ltu64($l6, (__sub64($l7, $l10)));
if ($t36) { break 4; }
$l6 = __add64($l6, 1);
} while (false);
$l10 = __add64($l6, $l10);
continue 2;
} while (false);
break;
}
F41::run(888634291, 216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
}
}
