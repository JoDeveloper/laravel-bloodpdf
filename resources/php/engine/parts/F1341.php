<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1341 {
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
$l14 = 0;
$l15 = 0.0;
$l4 = ($l2 + 22) & 0xFFFFFFFF;
if (($addr = $l1 + 784) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l4 + (__mul32((($l8 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = $l14;
$t1 = ($l3 === $l8);
if ($t1) { break 2; }
$l14 = ($l2 + 28) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3) { continue 1; }
break;
}
$l2 = ($l2 + 4294967274) & 0xFFFFFFFF;
do {
do {
$t4 = $l7 & 1;
if ($t4) { break 1; }
if (($addr = $l2 + 20) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l14 = $t5;
break 2;
} while (false);
do {
do {
$t6 = (__s32((__s8_32($l10 & 255))) > __s32(4294967295));
if ($t6) { break 1; }
$t7 = __loadI328S($l2 + 27);
$t8 = (($t7 >= 0x80000000 ? $t7 - 0x100000000 : $t7) > __s32(4294967295));
if ($t8) { break 1; }
do {
$t9 = F1320::run($l9);
$t10 = $t9 & 1;
if ($t10) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t12 = F1320::run($t11);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 2; }
} while (false);
if (($addr = $l2 + 20) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l14 = $t14;
$t15 = F1310::run($l1, $l14, $l11);
$l15 = $t15;
break 2;
} while (false);
if (($addr = $l2 + 20) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l14 = $t16;
$t17 = F1310::run($l1, $l11, $l14);
$l15 = $t17;
} while (false);
$l6 = $l6 + $l15;
} while (false);
$t18 = F1307::run($l1, $l14);
$l7 = $t18;
$l12 = (($l12 & 65535) + 1) & 0xFFFFFFFF;
$t19 = (($l12 & 65535) !== $l12);
if ($t19) { break 3; }
$l13 = $l13 + ((float)($l7 & 65535));
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t20;
if (($addr = $l2 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t21;
$l7 = $l5;
$l11 = $l14;
continue 2;
} while (false);
break;
}
__storeI3216($l0 + 16, $l12);
__storeF64($l0 + 8, $l6);
__storeF64($l0, $l13);
return;
} while (false);
F45::run(1836181383, 91);
throw new \RuntimeException('wasm trap: unreachable');
}
}
