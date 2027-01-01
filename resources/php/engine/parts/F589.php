<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F589 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
$l18 = 0.0;
$l16 = (namespace\__loadF64($l12));
$l17 = $l6;
if (((($l4 & 1) === 0))) { goto B6; }
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l17 = (\is_int($v64 = $l5 - $l6) ? $v64 : namespace\__sub64($l5, $l6));
if (((($l5 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B5; }
B6:
$l18 = (namespace\__loadF64($l1 + 24));
$t4 = namespace\__loadF64($l1);
$t5 = ($l3 + ($l7 + (($l8 + $l9) * (namespace\__u64tof($l17))))) - $t4;
$l9 = $l2 + $l16;
$t6 = namespace\__loadF64($l1 + 8);
F556::run($l1, $t5, $l9 - $t6, ($l0 + 1896) & 0xFFFFFFFF, ($l0 + 2616) & 0xFFFFFFFF);
F557::run($l0, $l1, $l11);
$l8 = $l9 + $l18;
namespace\__storeF64($l12, $l8);
$l9 = (namespace\__loadF64($l13));
$l10 = $l8 - $l10;
if ((($l9 > $l10))) { goto B24; }
if ((($l10 != $l10))) { goto B24; }
if ((($l9 == $l10))) { goto B32; }
$l9 = $l10;
goto B24;
B32:
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l9))[1]))))[1];
B24:
namespace\__storeF64($l13, $l9);
$l17 = (namespace\__loadI64($l14));
namespace\__storeI64($l14, ((($l17 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l17);
namespace\f406($l15, $l1);
return;
B5:
namespace\f45(698969625, 9);
namespace\__trap();
}
}
