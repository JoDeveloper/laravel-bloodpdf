<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1302 {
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
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (($l1 & 65535) << (32 & 63)) | $l2;
$t0 = __loadI32($l0 + 1048);
$l6 = $t0;
$t1 = __loadI64($l0 + 1056);
$l7 = $t1;
$t2 = __loadI32($l0 + 1024);
$l8 = $t2;
$t3 = __loadI64($l0 + 1032);
$l9 = $t3;
$l10 = 0;
$l11 = 0;
$l12 = $l3 & 65535;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l9 === $l10);
if ($t4) { break 2; }
do {
do {
$t5 = __loadI64($l8);
$t6 = ($t5 !== $l5);
if ($t6) { break 1; }
$t7 = !__ltu64($l10, $l7);
if ($t7) { break 5; }
$t8 = __loadI3216U($l6);
$t9 = ($t8 === $l12);
if ($t9) { break 2; }
} while (false);
$l10 = __add64($l10, 1);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t10 = __loadI64($l0 + 1080);
$t11 = !__ltu64($l10, $t10);
if ($t11) { break 3; }
$t12 = __loadI32($l0 + 1072);
$t13 = __loadI3216U((($t12 + (($l11 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t13;
break 4;
} while (false);
$t14 = F1303::run($l0, $l1, $l3, $l2);
$l8 = $t14;
$t15 = __loadI32($l0 + 1024);
$l6 = $t15;
do {
$t16 = __loadI64($l0 + 1032);
$l10 = $t16;
$t17 = __loadI64($l0 + 1040);
$l9 = $t17;
$t18 = __ltu64($l10, $l9);
if ($t18) { break 1; }
F68::run(($l4 + 32) & 0xFFFFFFFF, $l6, $l10, $l9, 8, 4155938735);
$t19 = __loadI32($l4 + 32);
$l6 = $t19;
$t20 = __loadI64($l4 + 40);
$l9 = $t20;
__storeI64($l0 + 1024, 0);
__storeI64($l0 + 1040, $l9);
__storeI32($l0 + 1024, $l6);
} while (false);
__storeI64($l0 + 1032, __add64($l10, 1));
__storeI64((($l6 + (((($l10 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l5);
$t21 = __loadI32($l0 + 1048);
$l6 = $t21;
do {
$t22 = __loadI64($l0 + 1056);
$l10 = $t22;
$t23 = __loadI64($l0 + 1064);
$l5 = $t23;
$t24 = __ltu64($l10, $l5);
if ($t24) { break 1; }
F68::run(($l4 + 16) & 0xFFFFFFFF, $l6, $l10, $l5, 2, 4155938735);
$t25 = __loadI32($l4 + 16);
$l6 = $t25;
$t26 = __loadI64($l4 + 24);
$l5 = $t26;
__storeI64($l0 + 1048, 0);
__storeI64($l0 + 1064, $l5);
__storeI32($l0 + 1048, $l6);
} while (false);
__storeI64($l0 + 1056, __add64($l10, 1));
__storeI3216((($l6 + (((($l10 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
$t27 = __loadI32($l0 + 1072);
$l6 = $t27;
do {
$t28 = __loadI64($l0 + 1080);
$l10 = $t28;
$t29 = __loadI64($l0 + 1088);
$l5 = $t29;
$t30 = __ltu64($l10, $l5);
if ($t30) { break 1; }
F68::run($l4, $l6, $l10, $l5, 2, 4155938735);
$t31 = __loadI32($l4);
$l6 = $t31;
$t32 = __loadI64($l4 + 8);
$l5 = $t32;
__storeI64($l0 + 1072, 0);
__storeI64($l0 + 1088, $l5);
__storeI32($l0 + 1072, $l6);
} while (false);
__storeI64($l0 + 1080, __add64($l10, 1));
__storeI3216((($l6 + (((($l10 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l8);
break 3;
} while (false);
F41::run(2077969367, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2077969367, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l8;
}
}
