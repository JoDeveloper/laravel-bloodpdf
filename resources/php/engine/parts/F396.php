<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F396 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
do {
$t0 = ($l5 > 255);
if ($t0) { break 1; }
$l6 = ($l5 + 1) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l7 === $l1);
if ($t1) { break 2; }
do {
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l0 + (__mul32((($l7 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if (($addr = $l8 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
$t4 = !(($l5 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$l9 = 1;
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t5 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 2792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 < (0.999));
if ($t7) { break 4; }
if (($addr = $l5 + 3044) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = $t8;
if ($t9) { break 4; }
if (($addr = $l5 + 3111) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = $t10;
if ($t11) { break 4; }
$t12 = __loadI64((($l5 + 1936) & 0xFFFFFFFF));
$t13 = ($t12 !== 0);
if ($t13) { break 4; }
$l9 = 1;
$t14 = F2009::run($l5);
$t15 = $t14 & 1;
if ($t15) { break 4; }
$l9 = 1;
$t16 = __loadI32((($l5 + 1784) & 0xFFFFFFFF));
$t17 = __loadI64((($l5 + 1792) & 0xFFFFFFFF));
$l10 = $t17;
$t18 = F2010::run((($l10 === 0)) ? 1298688 : $t16, $l10);
$t19 = $t18 & 1;
if ($t19) { break 4; }
$l9 = 1;
$t20 = __loadI32((($l5 + 2648) & 0xFFFFFFFF));
$t21 = __loadI64((($l5 + 2656) & 0xFFFFFFFF));
$l10 = $t21;
$t22 = F2010::run((($l10 === 0)) ? 1298688 : $t20, $l10);
$t23 = $t22 & 1;
if ($t23) { break 4; }
do {
if (($addr = $l8 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t24;
$t25 = ($l5 === 4294967295);
if ($t25) { break 1; }
$t26 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t26) { break 1; }
$l5 = ($l3 + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t27 = __loadI64((($l5 + 248) & 0xFFFFFFFF));
$l10 = $t27;
$t28 = ($l10 === 0);
if ($t28) { break 1; }
$t29 = __loadI32((($l5 + 240) & 0xFFFFFFFF));
$l5 = $t29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l10 === 0);
if ($t30) { break 2; }
do {
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t31;
$t32 = ($l11 > 24);
if ($t32) { break 1; }
do {
$t33 = ($l11 === 24);
if ($t33) { break 1; }
$t34 = ((1 << ($l11 & 31)) & 0xFFFFFFFF) & 3883680;
if ($t34) { break 8; }
break 2;
} while (false);
$t35 = __loadI328U((($l5 + 328) & 0xFFFFFFFF));
$t36 = $t35;
if ($t36) { break 7; }
$t37 = __loadI328U((($l5 + 8) & 0xFFFFFFFF));
$t38 = $t37;
if ($t38) { break 7; }
$t39 = __loadI328U((($l5 + 408) & 0xFFFFFFFF));
$t40 = $t39;
if ($t40) { break 7; }
$t41 = __loadI328U((($l5 + 168) & 0xFFFFFFFF));
$t42 = $t41;
if ($t42) { break 7; }
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l5 = ($l5 + 624) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$t43 = __loadI64((($l8 + 40) & 0xFFFFFFFF));
$l10 = $t43;
$t44 = ($l10 === 0);
if ($t44) { continue 2; }
$l9 = 1;
if (($addr = $l8 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t46 = F396::run($t45, $l10, $l2, $l3, $l4, $l6);
$t47 = $t46 & 1;
if ($t47) { break 4; }
continue 2;
} while (false);
break;
}
F48::run(988035265, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
} while (false);
return $l9;
}
}
