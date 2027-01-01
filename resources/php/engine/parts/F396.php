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
if ((($l5 > 255))) { goto B9; }
$l6 = ($l5 + 1) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l1))) { goto B9; }
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l0 + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if (($addr = $l8 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B18; }
$l9 = 1;
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 2792) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) < (0.999)))) { goto B8; }
if (($addr = $l5 + 3044) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B8; }
if (($addr = $l5 + 3111) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B8; }
if ((((namespace\__loadI64((($l5 + 1936) & 0xFFFFFFFF))) !== 0))) { goto B8; }
$l9 = 1;
if (((F2009::run($l5)) & 1)) { goto B8; }
$l9 = 1;
$t16 = namespace\__loadI32((($l5 + 1784) & 0xFFFFFFFF));
$l10 = (namespace\__loadI64((($l5 + 1792) & 0xFFFFFFFF)));
if (((F2010::run((($l10 === 0)) ? 1298688 : $t16, $l10)) & 1)) { goto B8; }
$l9 = 1;
$t20 = namespace\__loadI32((($l5 + 2648) & 0xFFFFFFFF));
$l10 = (namespace\__loadI64((($l5 + 2656) & 0xFFFFFFFF)));
if (((F2010::run((($l10 === 0)) ? 1298688 : $t20, $l10)) & 1)) { goto B8; }
if (($addr = $l8 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l5 === 4294967295))) { goto B64; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B64; }
$l5 = ($l3 + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64((($l5 + 248) & 0xFFFFFFFF)));
if ((($l10 === 0))) { goto B64; }
$l5 = (namespace\__loadI32((($l5 + 240) & 0xFFFFFFFF)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B64; }
$l11 = (namespace\__loadI328U($l5));
if ((($l11 > 24))) { goto B83; }
if ((($l11 === 24))) { goto B88; }
if ((((1 << ($l11 & 31)) & 0xFFFFFFFF) & 3883680)) { goto B8; }
goto B83;
B88:
if (((namespace\__loadI328U((($l5 + 328) & 0xFFFFFFFF))))) { goto B8; }
if (((namespace\__loadI328U((($l5 + 8) & 0xFFFFFFFF))))) { goto B8; }
if (((namespace\__loadI328U((($l5 + 408) & 0xFFFFFFFF))))) { goto B8; }
if (((namespace\__loadI328U((($l5 + 168) & 0xFFFFFFFF))))) { goto B8; }
B83:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l5 = ($l5 + 624) & 0xFFFFFFFF;
continue 1;
}
B64:
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l10 = (namespace\__loadI64((($l8 + 40) & 0xFFFFFFFF)));
if ((($l10 === 0))) { continue 1; }
$l9 = 1;
if (($addr = $l8 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((F396::run((\unpack('V', $__bloodpdfEngineM, $addr)[1]), $l10, $l2, $l3, $l4, $l6)) & 1)) { goto B8; }
continue 1;
B18:
break;
}
namespace\f48(988035265, 27);
namespace\__trap();
B9:
$l9 = 0;
B8:
return $l9;
}
}
