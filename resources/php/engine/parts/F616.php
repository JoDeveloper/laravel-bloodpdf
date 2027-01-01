<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F616 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
do {
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$t2 = !(($l4 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l5 = 1;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t3 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 3085) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 === 1);
if ($t5) { break 2; }
if (($addr = $l1 + 600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = $t6;
if ($t7) { break 3; }
if (($addr = $l1 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = $t8;
if ($t9) { break 3; }
if (($addr = $l1 + 1016) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = $t10;
if ($t11) { break 3; }
$t12 = __loadI64((($l1 + 2536) & 0xFFFFFFFF));
$t13 = ($t12 !== 0);
if ($t13) { break 3; }
$t14 = __loadI64((($l1 + 1792) & 0xFFFFFFFF));
$t15 = ($t14 !== 0);
if ($t15) { break 3; }
if (($addr = $l0 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t16;
$t17 = ($l1 === 4294967295);
if ($t17) { break 2; }
$t18 = !(($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t18) { break 2; }
$t19 = __loadI64((((($l2 + ((($l1 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 200) & 0xFFFFFFFF));
$t20 = ($t19 === 0);
if ($t20) { break 2; }
break 3;
} while (false);
F48::run(1988432148, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
} while (false);
return $l5;
}
}
