<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2655 {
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
F2658::run(($l4 + 16) & 0xFFFFFFFF, $l2, $l3, 0);
$t1 = __loadI64($l4 + 24);
$l5 = $t1;
$t2 = __loadI64($l4 + 16);
$l6 = $t2;
F2658::run($l4, $l2, $l3, 1);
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
$t10 = F2648::run($l2, $l9, ($l2 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l9);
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
$l6 = $l11;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t13 = __ltu64($l8, (__add64($l6, 1)));
if ($t13) { break 1; }
$l1 = $l10;
break 13;
} while (false);
$t14 = !__ltu64($l6, $l3);
if ($t14) { break 2; }
$t15 = !__ltu64((__add64($l10, $l6)), $l1);
if ($t15) { break 3; }
$l6 = __add64($l6, -1);
$t16 = __loadI328U($l15);
$l17 = $t16;
$t17 = __loadI328U($l16);
$l18 = $t17;
$l16 = ($l16 + 4294967295) & 0xFFFFFFFF;
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
$t18 = ($l18 === $l17);
if ($t18) { continue 1; }
break;
}
$l8 = $l13;
$l6 = $l5;
$t19 = __ltu64((__sub64($l7, $l10)), $l5);
if ($t19) { break 11; }
break 5;
} while (false);
F48::run(1833619352, 165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1833619352, 172);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t20 = !__ltu64((__add64($l10, $l6)), $l1);
if ($t20) { break 3; }
do {
$t21 = __loadI328U($l15);
$t22 = __loadI328U($l16);
$t23 = ($t21 !== $t22);
if ($t23) { break 1; }
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 2;
} while (false);
break;
}
$l8 = 0;
$l6 = __add64($l6, $l12);
$t24 = __ltu64((__sub64($l7, $l10)), $l6);
if ($t24) { break 7; }
} while (false);
$l10 = __add64($l6, $l10);
continue 2;
} while (false);
break;
}
F48::run(1833619352, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1833619352, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1833619352, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __add64($l9, -1);
$l2 = ($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l5 = __add64(((__ltu64($l10, $l9)) ? $l9 : $l10), 1);
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ($l0 + (((__add64($l9, $l10)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = $l2;
$l6 = $l9;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t25 = __ltu64($l6, $l3);
if ($t25) { break 1; }
$l15 = ($l0 + (((__add64($l8, $l10)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = $l14;
$l6 = $l9;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t26 = (((int)(($l6 === 0))) === 0);
if ($t26) { break 1; }
$l1 = $l10;
break 10;
} while (false);
$t27 = !__ltu64($l8, $l3);
if ($t27) { break 2; }
$t28 = !__ltu64((__add64((__add64($l10, $l6)), -1)), $l1);
if ($t28) { break 3; }
$l6 = __add64($l6, -1);
$t29 = __loadI328U($l15);
$l17 = $t29;
$t30 = __loadI328U($l16);
$l18 = $t30;
$l16 = ($l16 + 4294967295) & 0xFFFFFFFF;
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
$t31 = ($l18 === $l17);
if ($t31) { continue 1; }
break;
}
$l6 = $l5;
$t32 = __ltu64((__sub64($l7, $l10)), $l5);
if ($t32) { break 8; }
break 5;
} while (false);
F48::run(1833619352, 296);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1833619352, 303);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t33 = !__ltu64((__add64($l10, $l6)), $l1);
if ($t33) { break 3; }
do {
$t34 = __loadI328U($l16);
$t35 = __loadI328U($l15);
$t36 = ($t34 !== $t35);
if ($t36) { break 1; }
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 2;
} while (false);
break;
}
$l6 = __sub64($l6, $l9);
$t37 = !__ltu64($l6, (__sub64($l7, $l10)));
if ($t37) { break 4; }
$l6 = __add64($l6, 1);
} while (false);
$l10 = __add64($l6, $l10);
continue 2;
} while (false);
break;
}
F48::run(1833619352, 245);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
}
}
