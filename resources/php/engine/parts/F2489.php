<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2489 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((($l4 > 15))) { goto B23; }
$l6 = (namespace\__loadI64($l2 + 40));
if ((($l6 === 0))) { goto B23; }
$t3 = namespace\__loadI64($l0 + 736);
$l7 = (namespace\__loadI32($l2 + 84));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B23; }
if (((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 728)) + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF))) & 28) === 4))) { goto B23; }
$t9 = namespace\__loadI64($l0 + 3160);
$l7 = (namespace\__loadI32($l2 + 88));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t9 ^ \PHP_INT_MIN)))) { goto B39; }
$l7 = ((namespace\__loadI32($l0 + 3152)) + ((($l7 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t13 = namespace\__loadF64($l7 + 64);
$t14 = namespace\__loadF64($l7 + 80);
$t15 = namespace\__loadF64($l7 + 32);
$t16 = namespace\__loadF64($l7 + 48);
$l8 = ((($l3 - $t13) - $t14) - $t15) - $t16;
if (((((int)(($l8 > (0.0)))) === 0))) { goto B23; }
$l9 = (namespace\__loadI32($l2 + 32));
if ((((namespace\__loadI64($l2 + 48)) !== 0))) { goto B56; }
namespace\__store24($l5 + 8, 0, $l6, $l9);
namespace\f519(($l5 + 8) & 0xFFFFFFFF, $l6, $l6, 2110436227);
$l9 = (namespace\__loadI32($l5 + 8));
$l10 = (namespace\__loadI64($l5 + 16));
namespace\__store24($l2 + 32, (namespace\__loadI64($l5 + 24)), $l10, $l9);
B56:
$l11 = ($l4 + 1) & 0xFFFFFFFF;
$l10 = 0;
$l12 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l9 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l13 = \abs($l12);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l10))) { goto B86; }
$t25 = namespace\__loadI64($l0 + 736);
$l7 = (namespace\__loadI32((($l4 + 84) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN)))) { goto B92; }
$l7 = ((namespace\__loadI32($l0 + 728)) + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l7 + 3036)) & 6) === 2))) { goto B92; }
if (((namespace\__loadI328U($l7 + 3087)))) { goto B92; }
if (((((int)(($l13 > (0.001)))) === 0))) { goto B106; }
F113::run($l0, $l4, 0.0, $l12);
B106:
$l14 = (namespace\__loadI328U((($l7 + 1488) & 0xFFFFFFFF)));
if ((($l14 === 2))) { goto B111; }
if ((($l14 !== 3))) { goto B92; }
if ((((namespace\__loadF64((($l7 + 1480) & 0xFFFFFFFF))) == (0.0)))) { goto B92; }
B111:
$t39 = namespace\__loadI64($l0 + 3160);
$l14 = (namespace\__loadI32((($l4 + 88) & 0xFFFFFFFF)));
if ((!(($l14 ^ \PHP_INT_MIN) < ($t39 ^ \PHP_INT_MIN)))) { goto B85; }
$l14 = ((namespace\__loadI32($l0 + 3152)) + ((($l14 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadF64($l14 + 32));
$l16 = (namespace\__loadF64($l14 + 48));
$l17 = (namespace\__loadF64($l14 + 64));
$l18 = (namespace\__loadF64($l14 + 80));
$l19 = (($l15 + $l16) + $l17) + $l18;
$t47 = namespace\__loadI328U((($l7 + 3037) & 0xFFFFFFFF));
$t48 = namespace\f253(($l7 + 1472) & 0xFFFFFFFF, $l8);
$t49 = F1191::run($t47, $t48, $l15, $l16, $l17, $l18);
$t50 = F1124::run($l7, $t49, $l8, $l15, $l16, $l17, $l18);
$l15 = $l19 + $t50;
$l16 = (namespace\__loadF64((($l4 + 24) & 0xFFFFFFFF)));
if (((((int)(($l15 > ($l16 + (0.01))))) === 0))) { goto B127; }
F1522::run($l0, $l1, $l4, $l15);
goto B82;
B127:
if (((((int)(($l15 < ($l16 + (-0.01))))) === 0))) { goto B92; }
if (((namespace\__loadI328U($l7 + 3038)))) { goto B91; }
B92:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
B91:
break;
}
namespace\__storeF64($l4 + 24, $l15);
$l7 = (namespace\__loadI32($l4 + 92));
if ((($l7 === 4294967295))) { goto B82; }
$l20 = (namespace\__loadI64($l0 + 4112));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B82; }
$l14 = (namespace\__loadI32($l0 + 4104));
$l21 = (($l7 * 696) & 0xFFFFFFFF);
$l7 = ($l14 + $l21) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l7 + 112) & 0xFFFFFFFF))) !== 1))) { goto B82; }
$l22 = ($l7 + 136) & 0xFFFFFFFF;
$l23 = ($l7 + 128) & 0xFFFFFFFF;
$l7 = ($l7 + 120) & 0xFFFFFFFF;
$l17 = $l15 - $l19;
if (((((int)(($l17 >= (0.0)))) === 0))) { goto B183; }
if ((($l17 != (0.0)))) { goto B182; }
B183:
$l17 = 0.0;
B182:
$l19 = (namespace\__loadF64($l22));
$l13 = (namespace\__loadF64($l23));
$l18 = (namespace\__loadF64($l7));
if ((((namespace\__loadI64($l0 + 4120)) === 0))) { goto B84; }
goto B83;
B86:
if (((((int)(($l12 > (0.0)))) === 0))) { goto B23; }
$l16 = (namespace\__loadF64($l2 + 24));
$l15 = $l12 + $l16;
if ((($l3 < $l15))) { goto B205; }
if ((($l15 != $l15))) { goto B205; }
if ((($l3 == $l15))) { goto B213; }
$l3 = $l15;
goto B205;
B213:
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) | (\unpack('q', \pack('e', $l3))[1]))))[1];
B205:
if (((((int)(($l3 > $l16))) === 0))) { goto B23; }
namespace\__storeF64($l2 + 24, $l3);
F962::run($l0, $l1, $l2);
goto B23;
B85:
namespace\f48(1055218113, 160);
namespace\__trap();
B84:
namespace\__store24($l5 + 8, 0, $l20, $l14);
namespace\f149(($l5 + 8) & 0xFFFFFFFF, $l20, $l20, 2110436227);
$l14 = (namespace\__loadI32($l5 + 8));
$l20 = (namespace\__loadI64($l5 + 16));
namespace\__store24($l0 + 4104, (namespace\__loadI64($l5 + 24)), $l20, $l14);
B83:
$l7 = ($l14 + $l21) & 0xFFFFFFFF;
namespace\__storeF64((($l7 + 144) & 0xFFFFFFFF), $l17);
namespace\__storeF64((($l7 + 136) & 0xFFFFFFFF), $l19);
namespace\__storeF64((($l7 + 128) & 0xFFFFFFFF), $l13);
namespace\__storeF64((($l7 + 120) & 0xFFFFFFFF), $l18);
namespace\__storeI328((($l7 + 112) & 0xFFFFFFFF), 1);
B82:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
F2489::run($l0, $l1, $l4, $l15, $l11);
$l12 = $l12 + ($l15 - $l16);
continue 1;
}
B39:
namespace\f48(1055218113, 60);
namespace\__trap();
B23:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
