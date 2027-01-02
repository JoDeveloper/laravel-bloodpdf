<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1971 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l4 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l2 <= -1))) { goto B31; }
$l5 = (namespace\__loadI32($l1 + 76));
namespace\f20(($l4 + 16) & 0xFFFFFFFF, $l2 << (1 & 63), 0, $l3, 0);
if (((((int)(((namespace\__loadI64($l4 + 24)) === 0))) === 0))) { goto B30; }
$l6 = (namespace\__loadI64($l4 + 16));
$l7 = (namespace\__loadI6432U($l1 + 80));
$l8 = (\is_int($v64 = $l6 + $l7) ? $v64 : namespace\__add64($l6, $l7));
if (((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B29; }
$l6 = (\is_int($v64 = $l8 + 64) ? $v64 : namespace\__add64($l8, 64));
if (((($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B28; }
if ((!((8388608 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B50; }
namespace\__storeI328($l0, 0);
goto B25;
B50:
$l9 = ($l4 + 144) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1 + 91)) !== 1))) { goto B59; }
$t11 = namespace\__loadI32($l1);
$l8 = (namespace\__loadI64($l1 + 8));
F1418::run(($l4 + 32) & 0xFFFFFFFF, (($l8 === 0)) ? 1299584 : $t11, $l8, namespace\__add64((namespace\__add64(((\is_int($v64 = $l3 * $l2) ? $v64 : namespace\__mul64($l3, $l2))), $l7)), 64));
$l10 = ($l4 + 40) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l4 + 32)))) { goto B57; }
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l9, (namespace\__loadI64($l10)));
goto B58;
B59:
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l9, (namespace\__loadI64($l1)));
F254::run($l9);
B58:
$l11 = (namespace\__loadI64($l4 + 160));
$l12 = (namespace\__loadI64($l4 + 152));
$l13 = (namespace\__loadI32($l4 + 144));
if ((((namespace\__loadI328U($l1 + 94)) > 9))) { goto B27; }
$l1 = (namespace\__loadI32($l4 + 148));
goto B26;
B57:
namespace\__storeI64($l4 + 184, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l4 + 176, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l4 + 168, (namespace\__loadI64($l10)));
namespace\f64(($l4 + 168) & 0xFFFFFFFF);
namespace\__storeI328($l0, 0);
goto B25;
B31:
namespace\f45(549303976, 12);
namespace\__trap();
B30:
namespace\f45(549303976, 11);
namespace\__trap();
B29:
namespace\f45(549303976, 10);
namespace\__trap();
B28:
namespace\f45(549303976, 9);
namespace\__trap();
B27:
$l14 = (\is_int($v64 = $l3 * $l5) ? $v64 : namespace\__mul64($l3, $l5));
$l15 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
namespace\f20($l4, $l7, 0, $l15, 0);
if (((((int)(((namespace\__loadI64($l4 + 8)) === 0))) === 0))) { goto B125; }
$t32 = namespace\__loadI64($l4);
if ((!(($l12 ^ \PHP_INT_MIN) < ($t32 ^ \PHP_INT_MIN)))) { goto B129; }
if ((($l11 === 0))) { goto B133; }
namespace\f80($l13);
B133:
namespace\__storeI328($l0, 0);
goto B25;
B129:
namespace\f93(($l4 + 112) & 0xFFFFFFFF, (\is_int($v64 = $l14 * $l7) ? $v64 : namespace\__mul64($l14, $l7)));
if (($l5)) { goto B143; }
$l8 = 0;
namespace\__storeI64($l4 + 88, 0);
$l1 = 0;
$l16 = 0;
goto B142;
B143:
$l8 = (namespace\f266($l14, 1, 1098607953));
$l6 = (namespace\f266($l14, 1, 1098607953));
namespace\__storeI32($l4 + 92, 0);
$l1 = ($l8 & 0xFFFFFFFF);
$l16 = ($l6 & 0xFFFFFFFF);
$l8 = $l14;
B142:
namespace\__storeI64($l4 + 104, $l14);
namespace\__storeI64($l4 + 96, $l14);
namespace\__storeI32($l4 + 88, $l16);
$l17 = (($l12 === 0)) ? 1299584 : $l13;
$l18 = ((namespace\__mul32($l5, (($l3 & 0xFFFFFFFF)))) + 1) & 0xFFFFFFFF;
$l5 = 0;
$l9 = $l13;
$l19 = 1;
$l20 = $l14;
$l21 = $l8;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l6))) { goto B175; }
$t39 = namespace\__loadI328U($l9);
F1420::run(($l4 + 32) & 0xFFFFFFFF, $t39, $l17, $l12, $l19, (($l8 === 0)) ? 1299584 : $l1, $l8, (int)(($l6 !== 0)), $l14, $l3, ($l4 + 88) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4 + 32)) === 0))) { goto B174; }
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l4 + 72, (namespace\__loadI64($l4 + 48)));
namespace\__storeI64($l4 + 64, (namespace\__loadI64($l4 + 40)));
namespace\f64(($l4 + 64) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 104)) === 0))) { goto B190; }
namespace\f80((namespace\__loadI6432U($l4 + 88)));
B190:
if ((($l21 === 0))) { goto B197; }
namespace\f80($l1);
B197:
if ((((namespace\__loadI64($l4 + 128)) === 0))) { goto B202; }
namespace\f80((namespace\__loadI6432U($l4 + 112)));
B202:
if ((($l11 === 0))) { goto B209; }
namespace\f80($l13);
B209:
namespace\__storeI328($l0, 0);
goto B25;
B175:
if ((($l20 === 0))) { goto B217; }
namespace\f80($l16);
B217:
if ((($l21 === 0))) { goto B222; }
namespace\f80($l1);
B222:
if ((($l11 === 0))) { goto B227; }
namespace\f80($l13);
B227:
$l11 = (namespace\__loadI64($l4 + 128));
$l12 = (namespace\__loadI64($l4 + 120));
$l1 = (namespace\__loadI32($l4 + 116));
$l13 = (namespace\__loadI32($l4 + 112));
goto B26;
B174:
$l10 = (namespace\__loadI32($l4 + 88));
$l22 = (namespace\__loadI64($l4 + 96));
F1417::run(($l4 + 112) & 0xFFFFFFFF, (($l22 === 0)) ? 1299584 : $l10, $l22);
namespace\__storeI64($l4 + 96, $l8);
namespace\__storeI32($l4 + 88, $l1);
$l23 = (namespace\__loadI64($l4 + 104));
namespace\__storeI64($l4 + 104, $l21);
$l24 = (namespace\__loadI32($l4 + 92));
namespace\__storeI32($l4 + 92, $l5);
$l9 = ($l9 + $l18) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l19 + $l15) ? $v64 : namespace\__add64($l19, $l15));
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l16 = $l1;
$l20 = $l21;
$l1 = $l10;
$l5 = $l24;
$l8 = $l22;
$l21 = $l23;
continue 1;
}
B125:
namespace\f45(549303976, 65);
namespace\__trap();
B26:
if ((!namespace\__ltu64($l12, ((\is_int($v64 = $l3 * $l2) ? $v64 : namespace\__mul64($l3, $l2)))))) { goto B270; }
if ((($l11 === 0))) { goto B273; }
namespace\f80($l13);
B273:
namespace\__storeI328($l0, 0);
goto B25;
B270:
namespace\__storeI64($l0 + 24, $l11);
namespace\__storeI64($l0 + 16, $l12);
namespace\__storeI32($l0 + 12, $l1);
namespace\__storeI32($l0 + 8, $l13);
namespace\__storeI328($l0, 1);
B25:
$__bloodpdfEngineG0 = ($l4 + 192) & 0xFFFFFFFF;
}
}
