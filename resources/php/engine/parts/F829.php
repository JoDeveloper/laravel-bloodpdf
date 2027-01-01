<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F829 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l2 = (namespace\__loadI64($l0 + 2280));
$l3 = (namespace\__loadI32($l1 + 88));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B17; }
$l4 = (namespace\__loadI64($l1 + 40));
if ((($l4 === 0))) { goto B16; }
$l5 = (namespace\__loadI32($l1 + 32));
$l6 = (namespace\__loadI32($l5 + 88));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B15; }
$l7 = (namespace\__loadI32($l0 + 2272));
$l1 = ($l7 + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadF64($l1 + 80));
$l9 = (namespace\__loadF64($l1 + 64));
$l10 = (namespace\__loadF64($l1 + 48));
$l11 = (namespace\__loadF64($l1 + 32));
$l3 = ($l5 + 88) & 0xFFFFFFFF;
$l12 = 0;
$t13 = namespace\__loadF64($l5 + 8);
$t14 = namespace\__loadF64((($l7 + ((($l6 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l13 = $t13 - $t14;
$l14 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l3 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l12))) { goto B54; }
$l0 = (namespace\__loadI32($l1));
if ((!(($l0 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B14; }
$l15 = (namespace\__loadF64((((($l7 + ((($l0 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF)));
if (((((int)(($l15 >= (0.0)))) === 0))) { goto B64; }
if ((($l15 != (0.0)))) { goto B63; }
B64:
$l15 = 0.0;
B63:
$l0 = ($l1 + 4294967232) & 0xFFFFFFFF;
$l5 = ($l1 + 4294967216) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$t21 = namespace\__loadF64($l5);
$t22 = namespace\__loadF64($l0);
$l15 = $l15 + ($t21 + $t22);
if ((($l14 > $l15))) { continue 1; }
if ((($l15 != $l15))) { continue 1; }
break;
}
$l14 = (($l14 == $l15)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1]) : $l15;
continue 1;
B54:
break;
}
$l15 = 0.0;
$l14 = $l14 - $l13;
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B93; }
$l15 = $l14;
if ((($l14 != (0.0)))) { goto B93; }
$l15 = 0.0;
B93:
$s0 = ($l10 + $l8) + (($l11 + $l9) + $l15);
return $s0;
B17:
namespace\f48(1787928839, 1);
namespace\__trap();
B16:
namespace\f48(1787928839, 32);
namespace\__trap();
B15:
namespace\f48(1787928839, 25);
namespace\__trap();
B14:
namespace\f48(1787928839, 57);
namespace\__trap();
}
}
