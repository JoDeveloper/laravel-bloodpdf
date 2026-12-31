<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F74 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l4;
$t0 = __loadI32(0 + 3294552);
$l5 = $t0;
__storeI32(0 + 3294552, ($l5 + 1) & 0xFFFFFFFF);
do {
$t1 = (__s32($l5) < __s32(0));
if ($t1) { break 1; }
do {
do {
$t2 = __loadI328U(0 + 3294544);
$t3 = $t2;
if ($t3) { break 1; }
__storeI328(0 + 3294544, 1);
$t4 = __loadI32(0 + 3294540);
__storeI32(0 + 3294540, ($t4 + 1) & 0xFFFFFFFF);
$t5 = __loadI32(0 + 3294548);
$l5 = $t5;
$t6 = (__s32($l5) <= __s32(4294967295));
if ($t6) { break 3; }
$l1 = ($l5 + 1) & 0xFFFFFFFF;
$t7 = (__s32($l1) >= __s32($l5));
if ($t7) { break 2; }
F71::run(1053828, 28, 1053856);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = __loadI32($l1 + 24);
global $__bloodpdfWoff2T;
($__bloodpdfWoff2T[$t8])(($l4 + 8) & 0xFFFFFFFF, $l0);
break 2;
} while (false);
__storeI32(0 + 3294548, ($l1 + 4294967295) & 0xFFFFFFFF);
__storeI328(0 + 3294544, 0);
$t9 = ($l2 === 0);
if ($t9) { break 1; }
F75::run();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
}
}
