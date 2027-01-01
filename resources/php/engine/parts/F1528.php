<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1528 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l20 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l20;
$t0 = namespace\__loadI64($l1 + 736);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B13; }
$l21 = ((namespace\__loadI32($l1 + 728)) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((($l11 & 255) !== 1))) { goto B19; }
if ((((namespace\__loadI328U((($l21 + 3035) & 0xFFFFFFFF))) !== 14))) { goto B11; }
if ((($l12 > $l10))) { goto B11; }
if ((($l10 != $l10))) { goto B11; }
if ((($l12 == $l10))) { goto B29; }
$l12 = $l10;
goto B11;
B29:
$l12 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
goto B11;
B19:
F1524::run(($l20 + 8) & 0xFFFFFFFF, $l21, $l10, $l13, $l14);
if ((((namespace\__loadI64($l20 + 8)) === 1))) { goto B12; }
$t11 = namespace\__loadF64($l6);
$t12 = namespace\__loadF64($l6 + 16);
$t13 = namespace\__loadF64($l7);
$t14 = namespace\__loadF64($l7 + 16);
$l12 = (F1124::run($l21, $l10, $l13, $t11, $t12, $t13, $t14));
goto B11;
B13:
namespace\f48(1114906827, 1);
namespace\__trap();
B12:
$t16 = namespace\__loadI328U((($l21 + 3037) & 0xFFFFFFFF));
$t17 = namespace\__loadI64($l20 + 16);
$l12 = (namespace\__loadF64($l6));
$l10 = (namespace\__loadF64($l6 + 16));
$l22 = (namespace\__loadF64($l7));
$l23 = (namespace\__loadF64($l7 + 16));
$t22 = F1191::run($t16, \unpack('e', \pack('q', $t17))[1], $l12, $l10, $l22, $l23);
$l12 = (F1124::run($l21, $t22, $l13, $l12, $l10, $l22, $l23));
B11:
$l21 = 103;
$l24 = (namespace\__loadI64($l19 + 8));
$l25 = $l24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === 0))) { goto B71; }
$l11 = (namespace\__loadI32($l19));
$l26 = (namespace\__loadI328U((($l11 + $l21) & 0xFFFFFFFF))) | 64;
if ((((namespace\__loadI64($l19 + 16)) !== 0))) { goto B80; }
namespace\__store24($l20 + 24, 0, $l25, $l11);
namespace\f519(($l20 + 24) & 0xFFFFFFFF, $l25, $l25, 2229813655);
$l11 = (namespace\__loadI32($l20 + 24));
$l25 = (namespace\__loadI64($l20 + 32));
namespace\__store24($l19, (namespace\__loadI64($l20 + 40)), $l25, $l11);
B80:
namespace\__storeI328((($l11 + $l21) & 0xFFFFFFFF), $l26);
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
$l21 = ($l21 + 104) & 0xFFFFFFFF;
continue 1;
}
B71:
F1771::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l14 + $l12, $l15, $l16, $l17, $l18, $l19);
$__bloodpdfEngineG0 = ($l20 + 48) & 0xFFFFFFFF;
}
}
