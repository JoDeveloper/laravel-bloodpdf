<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2258 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = (($l1 & 255) === 0);
if ($t0) { break 1; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$l4 = 0;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l4 === 14);
if ($t2) { break 2; }
$t3 = ($l3 === $l4);
if ($t3) { break 3; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t4 + $l1) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = ($t5 !== 1);
if ($t6) { continue 1; }
break;
}
$t7 = F280::run($l2, 24, 3167684919);
$l1 = $t7;
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 88);
__storeI32($l1 + 4, 0);
__storeI32($l1, 1051036);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, (\is_int($v64 = $t8 + 1) ? $v64 : __add64($t8, 1)));
} while (false);
return;
} while (false);
F48::run(2089617133, 5);
throw new \RuntimeException('wasm trap: unreachable');
}
}
