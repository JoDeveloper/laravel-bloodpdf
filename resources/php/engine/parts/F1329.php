<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1329 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l5 = 0;
do {
do {
$t0 = ($l1 > 7);
if ($t0) { break 1; }
$l6 = ((__mul32(((($l1 < 4)) ? ($l1 & 1) : (($l1 + 4294967294) & 0xFFFFFFFF)), 224)) + 1225968) & 0xFFFFFFFF;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)(($l7 < -6917529027641081856));
$l7 = ($l1) ? (((($l7 >> 56) & 255)) & 31) : $t2;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l1) ? $l2 : $t3;
$l8 = 0.0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l7 === 0);
if ($t4) { break 2; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t5;
$t6 = (((($l2 + 4294967169) & 0xFFFFFFFF) & 255) < 161);
if ($t6) { break 4; }
$t7 = __loadI328U((((($l6 + $l2) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF));
$l2 = $t7;
$t8 = ($l2 >= 70);
if ($t8) { break 3; }
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t9 = __loadI3216U((((($l2 << (1 & 31)) & 0xFFFFFFFF) + 1227312) & 0xFFFFFFFF));
$l8 = $l8 + ($l4 + ($l3 * (__fdiv(((float)$t9), (1000.0)))));
continue 1;
}
} while (false);
$l7 = \unpack('q', \pack('e', $l8))[1];
$l5 = 1;
break 3;
} while (false);
F48::run(686070622, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
} while (false);
__storeI64($l0 + 8, $l7);
__storeI64($l0, $l5);
}
}
