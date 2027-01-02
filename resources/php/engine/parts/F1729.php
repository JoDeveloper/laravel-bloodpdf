<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1729 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l10 = ($__bloodpdfEngineG0 - 800) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = 0;
$l12 = 0;
$l13 = (namespace\__loadI64($l1 + 8));
if ((($l13 === 0))) { goto B22; }
namespace\f73(($l10 + 8) & 0xFFFFFFFF, 0, 0, 0, 112, $l13, 0, 3138759363);
$l11 = (namespace\__loadI32($l10 + 8));
$l12 = (namespace\__loadI64($l10 + 24));
B22:
namespace\__store24($l10 + 776, $l12, 0, $l11);
$l14 = ($l9 + 1) & 0xFFFFFFFF;
$l15 = (int)(($l14 === 0));
$l16 = ((($l10 + 552) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l17 = ($l6 & 0xFFFFFFFF);
$l18 = ((($l10 + 664) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l19 = (namespace\__loadI64($l1 + 16));
$l20 = (int)(($l14 > 255));
$l12 = $l13;
$l21 = (namespace\__loadI32($l1));
$l1 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B53; }
namespace\__copy($__bloodpdfEngineM, ($l10 + 552) & 0xFFFFFFFF, $l1, 112);
if ((($l19 !== 0))) { goto B59; }
F424::run(($l10 + 552) & 0xFFFFFFFF);
B59:
namespace\__copy($__bloodpdfEngineM, ($l10 + 664) & 0xFFFFFFFF, ($l10 + 552) & 0xFFFFFFFF, 112);
$t8 = namespace\__loadI64($l3 + 264);
$l11 = (namespace\__loadI32($l10 + 748));
if ((!(($l11 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B52; }
$l22 = (namespace\__loadI328U($l10 + 770));
$l9 = ((namespace\__loadI32($l3 + 256)) + ((($l11 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((F1886::run($l22, $l9)) & 1)) { goto B72; }
if (($l2 & 1)) { goto B71; }
if (((((F2386::run(($l10 + 664) & 0xFFFFFFFF, $l9)) & 1) === 0))) { goto B71; }
B72:
$t18 = namespace\__loadI32($l7);
$l23 = (namespace\__loadI64($l7 + 8));
F1742::run($l8, ($l10 + 552) & 0xFFFFFFFF, (($l23 === 0)) ? 1299584 : $t18, $l23);
goto B70;
B71:
if (((((F1259::run(($l10 + 664) & 0xFFFFFFFF, $l9)) & 1) === 0))) { goto B92; }
namespace\f439(($l10 + 776) & 0xFFFFFFFF, ($l10 + 552) & 0xFFFFFFFF);
goto B70;
B92:
$l24 = 2294967296;
$l25 = (namespace\__loadI32($l10 + 756));
$l26 = (int)(($l25 === 4294967295));
if (($l26)) { goto B100; }
if ((!(($l25 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B100; }
$l24 = (namespace\__loadI32((($l5 + ((($l25 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656));
B100:
if (((F1739::run($l9, $l24)) & 1)) { goto B111; }
if (($l15)) { goto B51; }
if (($l20)) { goto B111; }
namespace\__storeI64($l10 + 528, 0);
namespace\__storeI64($l10 + 536, 0);
namespace\__storeI64($l10 + 544, 0);
$l27 = (namespace\__loadI328U($l10 + 771));
namespace\__storeI328($l10 + 771, $l27 | 128);
if ((((namespace\__loadI328U($l9 + 3133)) !== 3))) { goto B125; }
if (((((($l22 + 4294967289) & 0xFFFFFFFF) & 255) < 4))) { goto B125; }
namespace\__copy($__bloodpdfEngineM, ($l10 + 80) & 0xFFFFFFFF, ($l10 + 664) & 0xFFFFFFFF, 112);
F424::run(($l10 + 80) & 0xFFFFFFFF);
namespace\f439(($l10 + 528) & 0xFFFFFFFF, ($l10 + 80) & 0xFFFFFFFF);
B125:
$l28 = (F1716::run(($l10 + 664) & 0xFFFFFFFF, $l9, $l4, $l5, $l6, $l7));
if ((($l26 === 0))) { goto B138; }
$l22 = 0;
goto B137;
B138:
if ((($l25 >= $l17))) { goto B50; }
$l22 = (int)(((namespace\__loadI64((((($l5 + ((($l25 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF))) !== 0));
B137:
$l24 = (namespace\__loadI3216U($l10 + 768));
if (($l22)) { goto B152; }
if (((($l24 & 65535) === 0))) { goto B151; }
B152:
namespace\__storeI64($l10 + 56, 0);
namespace\__storeI64($l10 + 64, 0);
namespace\__storeI64($l10 + 72, 0);
$t41 = namespace\__loadI32($l10 + 752);
$t42 = namespace\__loadI32($l10 + 764);
F141::run(($l10 + 416) & 0xFFFFFFFF, 3, ($l10 + 664) & 0xFFFFFFFF, $l11, $t41, $t42, $l24, ($l10 + 56) & 0xFFFFFFFF);
namespace\__storeI328($l10 + 523, ($l27 & 2) | 160);
if ((($l22 === 0))) { goto B165; }
namespace\__storeI32($l10 + 508, $l25);
namespace\__storeI32($l10 + 496, (namespace\__loadI32($l10 + 744)));
B165:
namespace\__storeI3216($l10 + 768, 0);
$t45 = namespace\__loadI32($l7);
$l23 = (namespace\__loadI64($l7 + 8));
F1742::run($l8, ($l10 + 416) & 0xFFFFFFFF, (($l23 === 0)) ? 1299584 : $t45, $l23);
B151:
if ((((namespace\__loadI64($l10 + 704)) === 0))) { goto B178; }
F1729::run($l18, $l16, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l14);
namespace\f150(0, 0, 0);
B178:
if (((($l28 & 1) === 0))) { goto B185; }
$l23 = (namespace\__loadI64($l7 + 8));
if ((($l23 === 0))) { goto B185; }
namespace\__storeI64($l7 + 8, (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1)));
B185:
if ((((namespace\__loadI64($l10 + 536)) === 0))) { goto B195; }
$t54 = namespace\__loadI32($l10 + 752);
F141::run(($l10 + 304) & 0xFFFFFFFF, 3, ($l10 + 664) & 0xFFFFFFFF, $l11, $t54, 0, 0, ($l10 + 528) & 0xFFFFFFFF);
namespace\__storeI328($l10 + 411, 160);
namespace\f439($l18, ($l10 + 304) & 0xFFFFFFFF);
goto B194;
B195:
$t55 = namespace\__loadI32($l10 + 528);
$t56 = namespace\__loadI64($l10 + 544);
namespace\f150($t55, 0, $t56);
B194:
if (((((int)(((namespace\__loadF64($l9 + 2784)) > (0.0)))) === 0))) { goto B111; }
namespace\__storeI64($l10 + 32, 0);
namespace\__storeI64($l10 + 40, 0);
namespace\__storeI64($l10 + 48, 0);
$l11 = (namespace\__loadI328U($l10 + 770));
$t60 = namespace\__loadI32($l10 + 748);
$t61 = namespace\__loadI32($l10 + 752);
F141::run(($l10 + 192) & 0xFFFFFFFF, $l11, ($l10 + 664) & 0xFFFFFFFF, $t60, $t61, 0, 0, ($l10 + 32) & 0xFFFFFFFF);
if ((($l11 !== 6))) { goto B220; }
$l11 = (namespace\__loadI32($l10 + 756));
if ((($l11 === 4294967295))) { goto B220; }
if ((($l11 >= $l17))) { goto B49; }
$l11 = ($l5 + ((($l11 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l11 + 152)) === 0))) { goto B220; }
namespace\__storeI64($l10 + 216, (namespace\__loadI64($l11 + 184)));
namespace\__storeI64($l10 + 208, (namespace\__loadI64($l11 + 176)));
namespace\__storeI64($l10 + 200, (namespace\__loadI64($l11 + 168)));
namespace\__storeI64($l10 + 192, (namespace\__loadI64($l11 + 160)));
B220:
namespace\__storeI328($l10 + 299, ((namespace\__loadI328U($l10 + 771)) & 4) | 32);
$t73 = namespace\__loadI32($l7);
$l23 = (namespace\__loadI64($l7 + 8));
F1742::run($l8, ($l10 + 192) & 0xFFFFFFFF, (($l23 === 0)) ? 1299584 : $t73, $l23);
B111:
namespace\f439(($l10 + 776) & 0xFFFFFFFF, ($l10 + 664) & 0xFFFFFFFF);
B70:
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l1 = ($l1 + 112) & 0xFFFFFFFF;
continue 1;
}
B53:
$l12 = (namespace\__loadI64(0 + 1299352));
$l23 = $l12 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l23 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1)))) | ($l12 & -4294967296));
namespace\f150($l21, ($l21) ? ((($l19 === 0)) ? $l13 : 0) : $l13, $l19);
namespace\__storeI6432(0 + 1299352, $l12);
namespace\__storeI64($l0, (namespace\__loadI64($l10 + 776)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l10 + 784)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l10 + 792)));
$__bloodpdfEngineG0 = ($l10 + 800) & 0xFFFFFFFF;
return;
B52:
namespace\f48(1569379681, 8);
namespace\__trap();
B51:
namespace\f45(1569379681, 51);
namespace\__trap();
B50:
namespace\f48(1569379681, 96);
namespace\__trap();
B49:
namespace\f48(1569379681, 247);
namespace\__trap();
}
}
