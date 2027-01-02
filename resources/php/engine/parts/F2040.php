<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2040 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = 1;
if (((F2046::run($l0)) & 1)) { goto B6; }
if (($addr = $l0 + 600) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B6; }
if (($addr = $l0 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B6; }
if (($addr = $l0 + 1016) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B6; }
if (($addr = $l0 + 680) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B6; }
if (($addr = $l0 + 3133) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 3))) { goto B6; }
if (((F1495::run(($l0 + 760) & 0xFFFFFFFF)) & 1)) { goto B30; }
if (((((((namespace\__loadI328U($l0 + 3051)) + 4294967295) & 0xFFFFFFFF) & 255) > 253))) { goto B30; }
if (((((int)(((namespace\__loadF64($l0 + 2720)) > (0.0)))) === 0))) { goto B30; }
if (((((((namespace\__loadI328U($l0 + 2731)) + 4294967295) & 0xFFFFFFFF) & 255) >= 254))) { goto B30; }
$s0 = 1;
return $s0;
B30:
if (($addr = $l0 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (\is_int($v64 = $t20 + 1) ? $v64 : namespace\__add64($t20, 1));
$l3 = 240;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
if (((((int)(($l2 === 0))) === 0))) { goto B52; }
$s0 = 0;
return $s0;
B52:
$l1 = 1;
$l4 = ((namespace\__loadI32($l0 + 2552)) + $l3) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l4 + 4294967216) & 0xFFFFFFFF))))) { goto B6; }
if (((namespace\__loadI328U((($l4 + 4294967056) & 0xFFFFFFFF))))) { goto B6; }
$l3 = ($l3 + 440) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l4)) === 0))) { continue 1; }
break;
}
B6:
return $l1;
}
}
