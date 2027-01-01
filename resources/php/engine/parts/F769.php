<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F769 {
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
if ((($l3 >= 256))) { goto B10; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B13; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\ord($__bloodpdfEngineM[$addr])) & 6) === 2))) { goto B10; }
$l4 = 1;
if (((F608::run($l0, $l1)) & 1)) { goto B10; }
if (($addr = $l5 + 3082) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((F466::run((\ord($__bloodpdfEngineM[$addr])))) & 1)) { goto B9; }
$l4 = 1;
if (($addr = $l5 + 3083) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((F466::run((\ord($__bloodpdfEngineM[$addr])))) & 1)) { goto B9; }
if (($addr = $l5 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B43; }
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t18 = ((\ord($__bloodpdfEngineM[$addr])) + 4294967295) & 0xFFFFFFFF;
if ($t18 === 0) { goto B43; } elseif ($t18 === 1) { goto B48; } elseif ($t18 === 2) { goto B43; } else { goto B48; }
B48:
if (($addr = $l5 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l5 + 2344) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t20;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (int)(($l6 < -6917529027641081856));
if ((($l8 !== (($l9) ? (((($l6 >> 56) & 255)) & 31) : $t22)))) { goto B9; }
$l10 = ($l5 + 2336) & 0xFFFFFFFF;
if (((((int)(($l8 === 0))) === 0))) { goto B70; }
$l2 = $l10;
goto B43;
B70:
$t25 = namespace\__loadI32($l2);
$l9 = ($l9) ? $l2 : $t25;
$l2 = $l10;
$t26 = namespace\__loadI32($l5 + 2336);
if (((namespace\f21(($l7) ? $l10 : $t26, $l9, ($l8 & 0xFFFFFFFF))))) { goto B9; }
B43:
$l5 = ($l3 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (\is_int($v64 = $t29 + 1) ? $v64 : namespace\__add64($t29, 1));
$l3 = 4294967192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if ((($l6 === 0))) { goto B10; }
$l4 = 1;
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($l3 + 104) & 0xFFFFFFFF;
if (((F769::run(($t31 + $l3) & 0xFFFFFFFF, $l1, $l2, $l5)) & 1)) { goto B9; }
continue 1;
}
B13:
namespace\f48(1489423291, 13);
namespace\__trap();
B10:
$l4 = 0;
B9:
return $l4;
}
}
