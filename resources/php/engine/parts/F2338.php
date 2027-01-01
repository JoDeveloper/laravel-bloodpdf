<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2338 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 10))) { goto B8; }
if (($addr = $l0 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== 4294967295))) { goto B8; }
if (((namespace\__loadI3216U($l0 + 100)))) { goto B8; }
$l2 = (namespace\__loadI64($l1 + 264));
$l3 = (namespace\__loadI32($l0 + 84));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B7; }
$l4 = (namespace\__loadI32($l1 + 256));
$l1 = ($l4 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((F2340::run($l1)) & 1) === 0))) { goto B8; }
if ((((namespace\__loadF64($l1 + 2696)) > (0.0)))) { goto B8; }
if ((((namespace\__loadF64($l1 + 2712)) > (0.0)))) { goto B8; }
if ((((namespace\__loadF64($l1 + 2728)) > (0.0)))) { goto B8; }
if ((((namespace\__loadF64($l1 + 2744)) > (0.0)))) { goto B8; }
$t20 = namespace\__loadI64($l0 + 40);
$l5 = (\is_int($v64 = $t20 + 1) ? $v64 : namespace\__add64($t20, 1));
$l3 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if (((((int)(($l5 === 0))) === 0))) { goto B49; }
$s0 = 1;
return $s0;
B49:
$l1 = ((namespace\__loadI32($l0 + 32)) + $l3) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l1 + 18) & 0xFFFFFFFF))) !== 11))) { goto B8; }
if ((((namespace\__loadI64((($l1 + 4294967252) & 0xFFFFFFFF))) !== 0))) { goto B8; }
if ((((namespace\__loadI32((($l1 + 8) & 0xFFFFFFFF))) !== 4294967295))) { goto B8; }
$l1 = (namespace\__loadI32($l1));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B6; }
$l1 = ($l4 + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((F2340::run($l1)) & 1) === 0))) { goto B8; }
if ((((namespace\__loadI328U($l1 + 3079)) === 0))) { goto B8; }
if (((F153::run($l1)) & 1)) { goto B8; }
if (((((F2344::run(($l1 + 2696) & 0xFFFFFFFF)) & 1) === 0))) { goto B8; }
if (((((F2344::run(($l1 + 2712) & 0xFFFFFFFF)) & 1) === 0))) { goto B8; }
if (((((F2344::run(($l1 + 2728) & 0xFFFFFFFF)) & 1) === 0))) { goto B8; }
$l3 = ($l3 + 104) & 0xFFFFFFFF;
if (((F2344::run(($l1 + 2744) & 0xFFFFFFFF)) & 1)) { continue 1; }
break;
}
B8:
$s0 = 0;
return $s0;
B7:
namespace\f48(2130054344, 20);
namespace\__trap();
B6:
namespace\f48(2130054344, 88);
namespace\__trap();
}
}
