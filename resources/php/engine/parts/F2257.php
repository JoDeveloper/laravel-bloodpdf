<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2257 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$t2 = F375::run((($l3 === 0)) ? 1298688 : $t0, $l3);
$l4 = $t2;
if (($addr = $l0 + 2000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
__storeI64($l0 + 2000, 0);
if (($addr = $l0 + 2008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
__storeI64($l0 + 2008, 0);
if (($addr = $l0 + 2016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
__storeI64($l0 + 2016, 0);
$l3 = $l6;
$l0 = $l5;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l3 === 0);
if ($t6) { break 2; }
__copy($__bloodpdfEngineM, $l2, $l0, 96);
do {
$t7 = ($l7 !== 0);
if ($t7) { break 1; }
F504::run($l2);
} while (false);
if (($addr = $l2 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t8;
$l9 = ($l8 + $l4) & 0xFFFFFFFF;
$t9 = ($l9 < $l8);
if ($t9) { break 3; }
__storeI32($l2 + 72, $l9);
$t10 = F68::run($l1, 96, 3653077281);
__copy($__bloodpdfEngineM, $t10, $l2, 96);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l0 = ($l0 + 96) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t11 = __loadI64(0 + 1298456);
$l3 = $t11;
$l10 = $l3 & 4294967295;
__storeI64(0 + 1298456, ((($l10 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1)))) | ($l3 & -4294967296));
F315::run($l5, ($l5) ? ((($l7 === 0)) ? $l6 : 0) : $l6, $l7);
__storeI6432(0 + 1298456, $l3);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1826538640, 12);
throw new \RuntimeException('wasm trap: unreachable');
}
}
