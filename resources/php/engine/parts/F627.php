<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F627 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = (\is_int($v64 = $l5 - $l4) ? $v64 : namespace\__sub64($l5, $l4));
if (((($l5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B25; }
$l12 = (namespace\__loadI328U($l1));
$l13 = $l12 & 1;
if ((namespace\__ltu64(((\is_int($v64 = $l13 + $l11) ? $v64 : namespace\__add64($l13, $l11))), $l13))) { goto B29; }
$l14 = (\is_int($v64 = $l8 + 4) ? $v64 : namespace\__add64($l8, 4));
$l15 = $l9 + (0.02);
$l16 = namespace\__sub64($l4, ((\is_int($v64 = $l5 + $l13) ? $v64 : namespace\__add64($l5, $l13))));
$l17 = ($l10 + 152) & 0xFFFFFFFF;
$l18 = -1.0;
$l12 = $l12 & 255;
$l13 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l11 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((\is_int($v64 = $l16 + $l13) ? $v64 : namespace\__add64($l16, $l13))) === 0))) { goto B53; }
$l8 = (\is_int($v64 = $l4 + $l13) ? $v64 : namespace\__add64($l4, $l13));
$l23 = ((int)(($l12 !== 0))) & ((int)(($l13 === 0)));
if (($l12)) { goto B58; }
$l24 = $l8;
goto B51;
B58:
$l24 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
if (((($l8 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B52; }
if ((($l23 === 0))) { goto B51; }
namespace\__copy($__bloodpdfEngineM, $l10, $l1, 112);
if ((((namespace\__loadI328U($l10)) === 1))) { goto B50; }
goto B49;
B53:
if (((($l21 & ((int)(($l20 > (0.0))))) !== 1))) { goto B75; }
$l22 = $l20 + $l22;
if (((((int)(($l22 > $l15))) === 0))) { goto B75; }
$l22 = $l22 - $l9;
$l18 = (($l18 < (0.0))) ? $l22 : ((($l22 < $l18)) ? $l22 : $l18);
B75:
namespace\__storeF64($l0 + 8, $l18);
namespace\__storeI64($l0, $l11);
$__bloodpdfEngineG0 = ($l10 + 256) & 0xFFFFFFFF;
return;
B52:
namespace\f45(188312764, 37);
namespace\__trap();
B51:
if (((($l24 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B92; }
namespace\f48(188312764, 49);
namespace\__trap();
B92:
namespace\__copy($__bloodpdfEngineM, $l10, ($l2 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF, 112);
if ((((namespace\__loadI328U($l10)) !== 1))) { goto B49; }
B50:
F781::run($l10);
B49:
namespace\__copy($__bloodpdfEngineM, ($l10 + 144) & 0xFFFFFFFF, $l10, 112);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if ((((namespace\__loadI328U($l10 + 144)) === 0))) { continue 1; }
$l8 = (namespace\__loadI64($l6 + 264));
$l25 = (namespace\__loadI32($l10 + 236));
if ((!(($l25 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B114; }
$l26 = (namespace\__loadI32($l6 + 256));
$l27 = (namespace\__loadF64($l10 + 176));
$t21 = namespace\__loadI32($l10 + 240);
F111::run(($l10 + 112) & 0xFFFFFFFF, $t21, $l7);
$l28 = 0;
$l29 = (F629::run($l17, $l26, $l8, 0));
$l30 = 0.0;
if (((($l21 & 1) === 0))) { goto B132; }
if (((((F628::run($l17, $l26, $l8, 0)) & 255) === 7))) { goto B137; }
if (((($l19 & 255) !== 7))) { goto B136; }
B137:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((($l11 !== 0))) { goto B135; }
namespace\f45(188312764, 98);
namespace\__trap();
B136:
$l28 = 1;
$t28 = namespace\__loadF64($l10 + 112);
$l20 = (F624::run($l20, $t28));
goto B131;
B135:
$l22 = 0.0;
$l20 = (namespace\__loadF64($l10 + 112));
if (((((int)(($l20 >= (0.0)))) === 0))) { goto B132; }
$l22 = 0.0;
if ((($l20 != (0.0)))) { goto B131; }
$l22 = 0.0;
B132:
$l20 = 0.0;
B131:
if (($l23)) { goto B168; }
$t34 = namespace\__loadI328U((((($l26 + ((($l25 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3083) & 0xFFFFFFFF));
$t35 = namespace\__loadF64($l10 + 128);
$l30 = (F630::run($l2, $l3, $l24, $l5, $t34, $t35, $l6, $l7, $l9));
B168:
$l19 = $l29 & 255;
$t37 = F626::run($l17, $l6, $l7);
$l23 = ((int)(($l30 <= (0.0)))) & $t37;
F613::run($l10);
if ((($l28 === 0))) { goto B180; }
$l31 = $l27 + ($l22 + $l20);
$l30 = $l31 + $l30;
if ((($l30 > $l15))) { goto B183; }
$l22 = $l31;
goto B110;
B183:
if ((($l23 === 0))) { goto B191; }
$l22 = ($l9 - $l22) - $l20;
if (((((int)(($l22 > (0.5)))) === 0))) { goto B191; }
if (((((int)(($l22 < ($l27 + (-0.5))))) === 0))) { goto B191; }
$l22 = $l27 - $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l22 > $l15))) === 0))) { goto B200; }
if (((($l14 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B200; }
$l22 = $l22 - $l9;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B200:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((($l11 === 0))) { goto B113; }
goto B110;
B191:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((($l11 === 0))) { goto B112; }
$l22 = $l30 - $l9;
$l18 = (($l18 < (0.0))) ? $l22 : ((($l22 < $l18)) ? $l22 : $l18);
$l22 = $l27;
goto B110;
B180:
if (((($l23 & (((int)(($l9 > (0.5)))) & ((int)(($l27 > $l15))))) !== 1))) { goto B111; }
$l22 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = $l11;
$l22 = $l22 - $l9;
if (((((int)(($l22 > $l15))) === 0))) { goto B228; }
$l11 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
B228:
$l11 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((($l11 !== 0))) { goto B110; }
namespace\f45(188312764, 317);
namespace\__trap();
B114:
namespace\f48(188312764, 56);
namespace\__trap();
B113:
namespace\f45(188312764, 218);
namespace\__trap();
B112:
namespace\f45(188312764, 262);
namespace\__trap();
B111:
$l22 = $l27 + ($l22 + $l20);
B110:
$l21 = 1;
$l20 = (namespace\__loadF64($l10 + 128));
continue 1;
}
B29:
namespace\f45(188312764, 13);
namespace\__trap();
B25:
namespace\f45(188312764, 19);
namespace\__trap();
}
}
