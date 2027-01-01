<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2324 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
$t2 = !(($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI328U((((($l5) ? $l0 : $t3) + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t5 = ($t4 <= 225);
if ($t5) { break 1; }
F119::run(($l3 + 48) & 0xFFFFFFFF, $l0, $l2);
if (($addr = $l3 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7;
do {
$t8 = ((($l1 + 4294839834) & 0xFFFFFFFF) > 25);
if ($t8) { break 1; }
$t9 = ((($l5 + 4294839834) & 0xFFFFFFFF) < 26);
if ($t9) { break 3; }
} while (false);
do {
do {
$t10 = ($l1 === 35);
if ($t10) { break 1; }
$t11 = ($l1 === 42);
if ($t11) { break 1; }
$t12 = ((($l1 + 4294967248) & 0xFFFFFFFF) < 10);
if ($t12) { break 1; }
do {
$t13 = ((($l1 + 4294837504) & 0xFFFFFFFF) > 4294964479);
if ($t13) { break 1; }
$t14 = ((($l1 + 4294954240) & 0xFFFFFFFF) >= 4294962432);
if ($t14) { break 1; }
$t15 = ($l1 === 174);
if ($t15) { break 1; }
$t16 = ($l1 !== 169);
if ($t16) { break 4; }
} while (false);
$l7 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = $l7;
$t17 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t17) { break 5; }
$l7 = (\is_int($v64 = $l4 - $l2) ? $v64 : __sub64($l4, $l2));
$t18 = (($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t18) { break 3; }
$t19 = ((59 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t19) { break 5; }
F119::run(($l3 + 16) & 0xFFFFFFFF, $l0, $l4);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t20;
if (($addr = $l3 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t21;
$t22 = ((($l1 + 4294839301) & 0xFFFFFFFF) < 5);
if ($t22) { continue 1; }
$t23 = ($l1 === 65039);
if ($t23) { continue 1; }
$t24 = ($l1 !== 8205);
if ($t24) { break 5; }
$t25 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t25) { break 5; }
F119::run($l3, $l0, $l7);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t26;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t27;
$t28 = ((($l1 + 4294837504) & 0xFFFFFFFF) > 4294964479);
if ($t28) { continue 1; }
$t29 = ((($l1 + 4294956032) & 0xFFFFFFFF) < 4294964992);
if ($t29) { break 5; }
continue 1;
}
} while (false);
$l4 = (($l5 === 65039)) ? $l4 : $l2;
$t30 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t30) { break 2; }
F119::run(($l3 + 32) & 0xFFFFFFFF, $l0, $l4);
$l4 = $l2;
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t32 = ($t31 !== 8419);
if ($t32) { break 3; }
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t33;
break 3;
} while (false);
F45::run(534451064, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l2;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
return $l4;
}
}
