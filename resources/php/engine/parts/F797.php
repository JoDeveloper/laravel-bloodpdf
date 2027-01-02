<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F797 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = ($l0 + 2840) & 0xFFFFFFFF;
$l11 = ($l0 + 1944) & 0xFFFFFFFF;
$l12 = ((($l9 + 127) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l13 = (($l9 + 120) & 0xFFFFFFFF) | 1;
$l14 = ((($l9 + 15) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l15 = $l6;
$l16 = (($l6 * 920) & 0xFFFFFFFF);
$l17 = $l8 & 1;
$l18 = $l5 & 1;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === $l2))) { goto B28; }
F657::run(($l9 + 232) & 0xFFFFFFFF, ($l1 + (namespace\__mul32((($l19 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF, $l11, $l10);
$t1 = namespace\__loadI64($l0 + 2872);
if ((!(($l15 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B27; }
$l8 = ((namespace\__loadI32($l0 + 2864)) + $l16) & 0xFFFFFFFF;
$t4 = namespace\__loadF64($l8 + 808);
$t5 = namespace\__loadF64($l8 + 816);
$t6 = namespace\__loadF64($l9 + 240);
F612::run(($l9 + 232) & 0xFFFFFFFF, $l3 + $t4, ($l7 + $t5) - $t6, $l11, $l10);
if ((($l17 === 0))) { goto B41; }
F798::run(($l9 + 232) & 0xFFFFFFFF, $l10);
B41:
if ((($l18 === 0))) { goto B46; }
F613::run($l0, ($l9 + 232) & 0xFFFFFFFF, $l6);
goto B26;
B46:
if ((((namespace\__loadI64($l0 + 2696)) === 0))) { goto B52; }
F773::run($l0, ($l9 + 232) & 0xFFFFFFFF, $l6, 0);
B52:
if ((((namespace\__loadI328U($l0 + 1936)) !== 1))) { goto B58; }
F799::run(($l9 + 232) & 0xFFFFFFFF, $l11);
B58:
if ((((namespace\__loadI328U($l9 + 338)) !== 7))) { goto B26; }
$l20 = ((namespace\__loadI32($l9 + 264)) + 92) & 0xFFFFFFFF;
$l21 = (namespace\__loadI64($l0 + 2856));
$l22 = (namespace\__loadI32($l0 + 2840));
$l23 = (namespace\__loadI64($l0 + 2848));
$l24 = 0;
$l25 = (namespace\__loadI64($l9 + 272));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = ($l20 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === $l24))) { goto B26; }
if ((((namespace\__loadI328U((($l8 + 14) & 0xFFFFFFFF))) !== 10))) { goto B86; }
$l5 = (namespace\__loadI32($l8));
if ((($l5 === 4294967295))) { goto B86; }
$l26 = $l5;
if (((($l26 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B85; }
B86:
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l8 = ($l8 + 112) & 0xFFFFFFFF;
continue 1;
B85:
break;
}
if ((($l21 !== 0))) { goto B104; }
namespace\__store24($l9 + 344, 0, $l23, $l22);
namespace\f144(($l9 + 344) & 0xFFFFFFFF, $l23, $l23, 1107810861);
$l22 = (namespace\__loadI32($l9 + 344));
$l23 = (namespace\__loadI64($l9 + 352));
$l21 = (namespace\__loadI64($l9 + 360));
namespace\__store24($l0 + 2840, $l21, $l23, $l22);
B104:
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l27 = (($l5 * 696) & 0xFFFFFFFF);
$l8 = ($l22 + $l27) & 0xFFFFFFFF;
$l5 = (namespace\__loadI328U($l8));
namespace\__copy($__bloodpdfEngineM, ($l9 + 127) & 0xFFFFFFFF, ($l8 + 1) & 0xFFFFFFFF, 105);
namespace\__storeI3216($l9 + 124, (namespace\__loadI3216U($l8 + 110)));
namespace\__storeI32($l9 + 120, (namespace\__loadI32($l8 + 106)));
namespace\__storeI328($l8, 0);
if ((($l5 === 0))) { continue 1; }
namespace\__storeI328($l9 + 12, (namespace\__loadI328U($l13 + 4)));
namespace\__storeI32($l9 + 8, (namespace\__loadI32($l13)));
namespace\__copy($__bloodpdfEngineM, $l14, $l12, 98);
if ((!(($l26 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B141; }
if ((($l21 !== 0))) { goto B144; }
namespace\__store24($l9 + 344, 0, $l23, $l22);
namespace\f144(($l9 + 344) & 0xFFFFFFFF, $l23, $l23, 1107810861);
$l22 = (namespace\__loadI32($l9 + 344));
$l23 = (namespace\__loadI64($l9 + 352));
$l21 = (namespace\__loadI64($l9 + 360));
namespace\__store24($l0 + 2840, $l21, $l23, $l22);
B144:
$l8 = ($l22 + $l27) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l8)) !== 1))) { goto B163; }
F791::run($l8);
B163:
namespace\__storeI328($l8, 1);
namespace\__copy($__bloodpdfEngineM, ($l8 + 1) & 0xFFFFFFFF, ($l9 + 15) & 0xFFFFFFFF, 105);
namespace\__storeI328($l8 + 106, 1);
namespace\__storeI32($l8 + 107, (namespace\__loadI32($l9 + 8)));
namespace\__storeI328($l8 + 111, (namespace\__loadI328U($l9 + 12)));
continue 1;
B141:
break;
}
namespace\f48(553905430, 128);
namespace\__trap();
B28:
$__bloodpdfEngineG0 = ($l9 + 368) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
B27:
namespace\f48(553905430, 19);
namespace\__trap();
B26:
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
$l28 = (namespace\__loadF64($l9 + 256));
F614::run($l0, $l6, ($l9 + 232) & 0xFFFFFFFF);
$l7 = $l4 + ($l7 + $l28);
continue 1;
}
return $s0;
}
}
