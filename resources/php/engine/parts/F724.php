<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F724 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
do {
$t0 = __loadI64((($l1 + 6672) & 0xFFFFFFFF));
$l7 = $t0;
$t1 = (((int)(($l7 === 0))) === 0);
if ($t1) { break 1; }
__storeI328($l0 + 24, 0);
__storeI64($l0 + 16, $l5);
__storeF64($l0 + 8, $l4);
__storeF64($l0, $l3);
break 2;
} while (false);
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
$t2 = __loadI32($l1 + 6304);
$t3 = __loadI64($l1 + 6312);
$l8 = $t3;
F752::run($l2, (($l8 === 0)) ? 1298368 : $t2, $l8, $l6, 0);
$t4 = __loadI32($l6);
$l9 = $t4;
do {
do {
$t5 = __loadI64($l6 + 8);
$l10 = $t5;
$t6 = ($l10 !== 0);
if ($t6) { break 1; }
__storeI328($l0 + 24, 0);
__storeI64($l0 + 16, $l5);
__storeF64($l0 + 8, $l4);
__storeF64($l0, $l3);
break 2;
} while (false);
$t7 = __loadI64($l1 + 6336);
$t8 = __loadI32($l1 + 6848);
$l2 = $t8;
$t9 = !__ltu64($l2, $t7);
if ($t9) { break 3; }
$l11 = (($l10 === 0)) ? 1298368 : $l9;
$t10 = __loadI32($l1 + 6328);
$l2 = ($t10 + (__mul32($l2, 920))) & 0xFFFFFFFF;
$t11 = __loadF64($l2 + 824);
$t12 = __loadF64($l2 + 856);
F743::run(($l6 + 24) & 0xFFFFFFFF, $l2, $t11, $t12);
$l12 = ($l1 + 5832) & 0xFFFFFFFF;
$t13 = F744::run(($l6 + 24) & 0xFFFFFFFF);
$l3 = $t13;
$t14 = __loadF64($l6 + 96);
$l13 = $t14 + (0.5);
$l14 = 0;
$t15 = __loadI328U($l6 + 88);
$l15 = (int)((($t15 & 255) === 1));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = $l15 & ((int)(($l5 !== 0)));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l11 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l10 === $l8);
if ($t16) { break 3; }
do {
do {
$t17 = __loadI32($l2);
$l17 = $t17;
$t18 = !__ltu64($l17, $l7);
if ($t18) { break 1; }
$t19 = __loadI32($l1 + 6664);
$l17 = ($t19 + (__mul32($l17, 232))) & 0xFFFFFFFF;
$t20 = __loadI328U($l17);
$t21 = $t20;
if ($t21) { break 2; }
} while (false);
$l8 = __add64($l8, 1);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l8 = __add64($l8, 1);
$t22 = __loadI328U($l17 + 225);
$l14 = ((int)(($t22 === 2))) | $l14;
$t23 = F749::run(($l17 + 8) & 0xFFFFFFFF, $l12);
$l18 = $l4 + $t23;
$t24 = $l16 & ((int)(($l18 > $l13)));
if ($t24) { continue 1; }
break;
}
$l5 = __add64($l5, 1);
$t25 = ($l5 === 0);
if ($t25) { break 6; }
$l4 = $l18;
continue 2;
} while (false);
break;
}
__storeI64($l0 + 16, $l5);
__storeF64($l0 + 8, $l4);
__storeI328($l0 + 24, $l14 & 1);
__storeF64($l0, (($l5 === 0)) ? (0.0) : ($l3 + $l4));
} while (false);
$t26 = __loadI64($l6 + 16);
$t27 = ($t26 === 0);
if ($t27) { break 1; }
F85::run($l9);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 176) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1376284391, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1376284391, 105);
throw new \RuntimeException('wasm trap: unreachable');
}
}
