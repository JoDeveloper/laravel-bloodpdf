<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1332 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l4 = ($l0 + 1256) & 0xFFFFFFFF;
$l5 = ($l0 + 1232) & 0xFFFFFFFF;
$l6 = (($l1 & 65535) << (32 & 63)) | $l2;
if (($addr = $l0 + 1256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
if (($addr = $l0 + 1264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1;
if (($addr = $l0 + 1232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2;
if (($addr = $l0 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t3;
$l11 = 0;
$l12 = 0;
$l13 = $l3 & 65535;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l10 === $l11);
if ($t4) { break 2; }
do {
do {
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t6 = ($t5 !== $l6);
if ($t6) { break 1; }
$t7 = !(($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t7) { break 5; }
if (($addr = $l7) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 === $l13);
if ($t9) { break 2; }
} while (false);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l0 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = !(($l11 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN));
if ($t11) { break 3; }
if (($addr = $l0 + 1280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t13 = __loadI3216U((($t12 + (($l12 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$s0 = $t13;
return $s0;
} while (false);
$t14 = F1334::run($l0, $l1, $l3, $l2);
$l9 = $t14;
$t15 = F74::run($l5, 8, 4155938735);
__storeI64($t15, $l6);
$t16 = F74::run($l4, 2, 4155938735);
__storeI3216($t16, $l3);
$t17 = F74::run(($l0 + 1280) & 0xFFFFFFFF, 2, 4155938735);
__storeI3216($t17, $l9);
$s0 = $l9;
return $s0;
} while (false);
F48::run(2077969367, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2077969367, 29);
throw new \RuntimeException('wasm trap: unreachable');
}
}
