<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1245 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
do {
do {
$t0 = __loadI328U($l0 + 102);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 92);
$l5 = $t2;
$t3 = ($l5 === 4294967295);
if ($t3) { break 1; }
$t4 = !__ltu64($l5, $l2);
if ($t4) { break 2; }
$t5 = __loadI32((((($l1 + (__mul32($l5, 696))) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF));
$l6 = $t5;
$t6 = ($l6 === 0);
if ($t6) { break 1; }
$t7 = __loadI32($l3);
$l5 = $t7;
$t8 = __loadI64($l3 + 8);
$l7 = $t8;
$l8 = 0;
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l7 === $l8);
if ($t9) { break 2; }
do {
$t10 = __loadI32($l5);
$t11 = ($t10 !== $l6);
if ($t11) { break 1; }
$t12 = __loadI64($l4 + 8);
$t13 = !__ltu64($l8, $t12);
if ($t13) { break 6; }
$t14 = __loadI32($l4);
$l5 = ($t14 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t15 = __loadF64($l5);
$t16 = __loadF64($l0 + 16);
__storeF64($l5, $t15 + $t16);
break 4;
} while (false);
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
F133::run($l3, $l6);
$t17 = __loadF64($l0 + 16);
F895::run($l4, $t17);
} while (false);
$t18 = __loadI64($l0 + 40);
$l8 = $t18;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l8 === 0);
if ($t19) { break 2; }
$t20 = __loadI32($l0 + 32);
F1245::run(($t20 + $l5) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
$l8 = __add64($l8, -1);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return;
} while (false);
F48::run(285029302, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(285029302, 40);
throw new \RuntimeException('wasm trap: unreachable');
}
}
