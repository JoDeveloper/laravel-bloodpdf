<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F926 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l4 = ($l2 + 14) & 0xFFFFFFFF;
$t0 = __loadI328U($l1 + 708);
$l5 = $t0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = ($l4 + (__mul32((($l8 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = $l12;
$t1 = ($l3 === $l8);
if ($t1) { break 2; }
$l12 = ($l2 + 20) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
$t2 = __loadI328U($l2);
$t3 = $t2;
if ($t3) { continue 1; }
break;
}
$l2 = ($l2 + 4294967282) & 0xFFFFFFFF;
do {
do {
$t4 = $l7 & 1;
if ($t4) { break 1; }
$t5 = __loadI3216U($l2 + 12);
$l12 = $t5;
break 2;
} while (false);
do {
do {
$t6 = (__s32((__s8_32($l9 & 255))) > __s32(4294967295));
if ($t6) { break 1; }
$t7 = __loadI328S($l2 + 18);
$t8 = (__s32($t7) > __s32(4294967295));
if ($t8) { break 1; }
$t9 = __loadI3216U($l2 + 12);
$l12 = $t9;
$t10 = F223::run($l1, $l12, $l10);
$l13 = $t10;
break 2;
} while (false);
$t11 = __loadI3216U($l2 + 12);
$l12 = $t11;
$t12 = F223::run($l1, $l10, $l12);
$l13 = $t12;
} while (false);
$l6 = $l6 + $l13;
} while (false);
$t13 = F738::run($l1, $l12);
$l7 = $t13;
$l11 = (($l11 & 65535) + 1) & 0xFFFFFFFF;
$t14 = (($l11 & 65535) !== $l11);
if ($t14) { break 3; }
$l6 = $l6 + ((float)($l7 & 65535));
$t15 = __loadI328U($l2 + 18);
$l9 = $t15;
$l7 = $l5;
$l10 = $l12;
continue 2;
} while (false);
break;
}
__storeI3216($l0 + 8, $l11);
__storeF64($l0, $l6);
return;
} while (false);
F38::run(1068591849, 78);
throw new \RuntimeException('wasm trap: unreachable');
}
}
