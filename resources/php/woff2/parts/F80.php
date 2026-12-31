<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F80 {
public static function run($l0) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l1;
do {
$t0 = __loadI32($l0);
$l2 = $t0;
$t1 = __loadI32($l2 + 4);
$l3 = $t1;
$t2 = (($l3 & 1) === 0);
if ($t2) { break 1; }
$t3 = __loadI32($l2);
$l2 = $t3;
__storeI32($l1 + 4, $l3 >> (1 & 31));
__storeI32($l1, $l2);
$t4 = __loadI32($l0 + 8);
$l0 = $t4;
$t5 = __loadI328U($l0 + 8);
$t6 = __loadI328U($l0 + 9);
F74::run($l1, 1053596, $t5, $t6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l1, 4294967295);
__storeI32($l1 + 12, $l0);
$t7 = __loadI32($l0 + 8);
$l0 = $t7;
$t8 = __loadI328U($l0 + 8);
$t9 = __loadI328U($l0 + 9);
F74::run($l1, 1053624, $t8, $t9);
throw new \RuntimeException('wasm trap: unreachable');
}
}
