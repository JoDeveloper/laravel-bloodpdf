<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2413 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if (($addr = $l0 + 106) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 10))) { goto B7; }
if (($addr = $l0 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== 4294967295))) { goto B7; }
if (((namespace\__loadI3216U($l0 + 104)))) { goto B7; }
$l3 = (namespace\__loadI32($l0 + 84));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B6; }
$l3 = ($l1 + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((F2415::run($l3)) & 1) === 0))) { goto B7; }
if ((((namespace\__loadF64($l3 + 2720)) > (0.0)))) { goto B7; }
if ((((namespace\__loadF64($l3 + 2736)) > (0.0)))) { goto B7; }
if ((((namespace\__loadF64($l3 + 2752)) > (0.0)))) { goto B7; }
if ((((namespace\__loadF64($l3 + 2768)) > (0.0)))) { goto B7; }
$t18 = namespace\__loadI64($l0 + 40);
$l4 = (\is_int($v64 = $t18 + 1) ? $v64 : namespace\__add64($t18, 1));
$l5 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if (((((int)(($l4 === 0))) === 0))) { goto B44; }
$s0 = 1;
return $s0;
B44:
$l3 = ((namespace\__loadI32($l0 + 32)) + $l5) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l3 + 22) & 0xFFFFFFFF))) !== 11))) { goto B7; }
if ((((namespace\__loadI64((($l3 + 4294967252) & 0xFFFFFFFF))) !== 0))) { goto B7; }
if ((((namespace\__loadI32((($l3 + 8) & 0xFFFFFFFF))) !== 4294967295))) { goto B7; }
$l3 = (namespace\__loadI32($l3));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B5; }
$l3 = ($l1 + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((F2415::run($l3)) & 1) === 0))) { goto B7; }
if ((((namespace\__loadI328U($l3 + 3103)) === 0))) { goto B7; }
if (((F149::run($l3)) & 1)) { goto B7; }
if (((((F2419::run(($l3 + 2720) & 0xFFFFFFFF)) & 1) === 0))) { goto B7; }
if (((((F2419::run(($l3 + 2736) & 0xFFFFFFFF)) & 1) === 0))) { goto B7; }
if (((((F2419::run(($l3 + 2752) & 0xFFFFFFFF)) & 1) === 0))) { goto B7; }
$l5 = ($l5 + 112) & 0xFFFFFFFF;
if (((F2419::run(($l3 + 2768) & 0xFFFFFFFF)) & 1)) { continue 1; }
break;
}
B7:
$s0 = 0;
return $s0;
B6:
namespace\f48(2130054344, 20);
namespace\__trap();
B5:
namespace\f48(2130054344, 88);
namespace\__trap();
}
}
