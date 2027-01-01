<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1943 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l4 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI32($l1 + 76));
$l6 = ($l4 + 160) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1 + 91)) !== 1))) { goto B35; }
namespace\f20(($l4 + 32) & 0xFFFFFFFF, $l2, 0, $l3, 0);
if (((((int)(((namespace\__loadI64($l4 + 40)) === 0))) === 0))) { goto B32; }
$l7 = (namespace\__loadI64($l4 + 32));
$t6 = namespace\__loadI6432U($l1 + 80);
$l8 = (\is_int($v64 = $l7 + $t6) ? $v64 : namespace\__add64($l7, $t6));
if (((($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B31; }
$l7 = (\is_int($v64 = $l8 + 64) ? $v64 : namespace\__add64($l8, 64));
if (((($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B30; }
$t9 = namespace\__loadI32($l1);
$l8 = (namespace\__loadI64($l1 + 8));
F259::run(($l4 + 48) & 0xFFFFFFFF, (($l8 === 0)) ? 1298688 : $t9, $l8, $l7);
$l9 = ($l4 + 56) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l4 + 48)))) { goto B33; }
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l6, (namespace\__loadI64($l9)));
goto B34;
B35:
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l6, (namespace\__loadI64($l1)));
F284::run($l6);
B34:
$l10 = (namespace\__loadI64($l4 + 176));
$l11 = (namespace\__loadI64($l4 + 168));
$l12 = (namespace\__loadI32($l4 + 160));
if ((((namespace\__loadI328U($l1 + 94)) > 9))) { goto B29; }
$l1 = (namespace\__loadI32($l4 + 164));
goto B28;
B33:
namespace\__storeI64($l4 + 200, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l4 + 192, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l4 + 184, (namespace\__loadI64($l9)));
namespace\f64(($l4 + 184) & 0xFFFFFFFF);
namespace\__storeI328($l0, 0);
goto B27;
B32:
namespace\f45(549303976, 19);
namespace\__trap();
B31:
namespace\f45(549303976, 18);
namespace\__trap();
B30:
namespace\f45(549303976, 17);
namespace\__trap();
B29:
$l13 = (namespace\__loadI6432U($l1 + 80));
$l14 = (\is_int($v64 = $l3 * $l5) ? $v64 : namespace\__mul64($l3, $l5));
$l15 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
namespace\f20(($l4 + 16) & 0xFFFFFFFF, $l13, 0, $l15, 0);
if (((((int)(((namespace\__loadI64($l4 + 24)) === 0))) === 0))) { goto B113; }
$t31 = namespace\__loadI64($l4 + 16);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t31 ^ \PHP_INT_MIN)))) { goto B117; }
if ((($l10 === 0))) { goto B121; }
namespace\f85($l12);
B121:
namespace\__storeI328($l0, 0);
goto B27;
B117:
namespace\f97(($l4 + 128) & 0xFFFFFFFF, (\is_int($v64 = $l14 * $l13) ? $v64 : namespace\__mul64($l14, $l13)));
if (($l5)) { goto B131; }
$l8 = 0;
namespace\__storeI64($l4 + 104, 0);
$l1 = 0;
$l16 = 0;
goto B130;
B131:
$l8 = (namespace\f267($l14, 1, 1098607953));
$l7 = (namespace\f267($l14, 1, 1098607953));
namespace\__storeI32($l4 + 108, 0);
$l1 = ($l8 & 0xFFFFFFFF);
$l16 = ($l7 & 0xFFFFFFFF);
$l8 = $l14;
B130:
namespace\__storeI64($l4 + 120, $l14);
namespace\__storeI64($l4 + 112, $l14);
namespace\__storeI32($l4 + 104, $l16);
$l17 = (($l11 === 0)) ? 1298688 : $l12;
$l18 = ((namespace\__mul32($l5, (($l3 & 0xFFFFFFFF)))) + 1) & 0xFFFFFFFF;
$l5 = 0;
$l6 = $l12;
$l19 = 1;
$l20 = $l14;
$l21 = $l8;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l7))) { goto B163; }
$t38 = namespace\__loadI328U($l6);
F1248::run(($l4 + 48) & 0xFFFFFFFF, $t38, $l17, $l11, $l19, (($l8 === 0)) ? 1298688 : $l1, $l8, (int)(($l7 !== 0)), $l14, $l3, ($l4 + 104) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4 + 48)) === 0))) { goto B162; }
namespace\__storeI64($l4 + 96, (namespace\__loadI64($l4 + 72)));
namespace\__storeI64($l4 + 88, (namespace\__loadI64($l4 + 64)));
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l4 + 56)));
namespace\f64(($l4 + 80) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 120)) === 0))) { goto B178; }
namespace\f85((namespace\__loadI6432U($l4 + 104)));
B178:
if ((($l21 === 0))) { goto B185; }
namespace\f85($l1);
B185:
if ((((namespace\__loadI64($l4 + 144)) === 0))) { goto B190; }
namespace\f85((namespace\__loadI6432U($l4 + 128)));
B190:
if ((($l10 === 0))) { goto B197; }
namespace\f85($l12);
B197:
namespace\__storeI328($l0, 0);
goto B27;
B163:
if ((($l20 === 0))) { goto B205; }
namespace\f85($l16);
B205:
if ((($l21 === 0))) { goto B210; }
namespace\f85($l1);
B210:
if ((($l10 === 0))) { goto B215; }
namespace\f85($l12);
B215:
$l10 = (namespace\__loadI64($l4 + 144));
$l11 = (namespace\__loadI64($l4 + 136));
$l1 = (namespace\__loadI32($l4 + 132));
$l12 = (namespace\__loadI32($l4 + 128));
goto B28;
B162:
$l9 = (namespace\__loadI32($l4 + 104));
$l22 = (namespace\__loadI64($l4 + 112));
F1246::run(($l4 + 128) & 0xFFFFFFFF, (($l22 === 0)) ? 1298688 : $l9, $l22);
namespace\__storeI64($l4 + 112, $l8);
namespace\__storeI32($l4 + 104, $l1);
$l23 = (namespace\__loadI64($l4 + 120));
namespace\__storeI64($l4 + 120, $l21);
$l24 = (namespace\__loadI32($l4 + 108));
namespace\__storeI32($l4 + 108, $l5);
$l6 = ($l6 + $l18) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l19 + $l15) ? $v64 : namespace\__add64($l19, $l15));
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l16 = $l1;
$l20 = $l21;
$l1 = $l9;
$l5 = $l24;
$l8 = $l22;
$l21 = $l23;
continue 1;
}
B113:
namespace\f45(549303976, 47);
namespace\__trap();
B28:
namespace\f20($l4, $l2, 0, $l3, 0);
if (((((int)(((namespace\__loadI64($l4 + 8)) === 0))) === 0))) { goto B26; }
$t65 = namespace\__loadI64($l4);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t65 ^ \PHP_INT_MIN)))) { goto B262; }
if ((($l10 === 0))) { goto B266; }
namespace\f85($l12);
B266:
namespace\__storeI328($l0, 0);
goto B27;
B262:
namespace\__storeI64($l0 + 24, $l10);
namespace\__storeI64($l0 + 16, $l11);
namespace\__storeI32($l0 + 12, $l1);
namespace\__storeI32($l0 + 8, $l12);
namespace\__storeI328($l0, 1);
B27:
$__bloodpdfEngineG0 = ($l4 + 208) & 0xFFFFFFFF;
return;
B26:
namespace\f45(549303976, 130);
namespace\__trap();
}
}
