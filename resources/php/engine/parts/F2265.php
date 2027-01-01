<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2265 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l13 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
$l14 = 0;
$l15 = 0;
if ((((namespace\__loadI328U($l10 + 1)) !== 1))) { goto B16; }
$l15 = (F100::run(($l1 + 280) & 0xFFFFFFFF));
B16:
$l16 = ($l1 + 280) & 0xFFFFFFFF;
$l17 = (F100::run($l16));
if ((((namespace\__loadI328U($l10 + 2)) !== 1))) { goto B26; }
$l14 = (F100::run($l16));
B26:
$l18 = 0;
$l19 = 0;
$l20 = 0;
if ((($l12 !== 0))) { goto B36; }
$l20 = 0;
if (((((namespace\__loadI328U($l10 + 3)) & 1) === 0))) { goto B36; }
$l20 = (F100::run($l16));
B36:
$t11 = namespace\__loadI328U($l10);
F2268::run($l1, $l17, $l6, $l7, $t11);
$l6 = 1;
if ((($l9 === 0))) { goto B52; }
$l21 = 0;
namespace\f78($l13, 0, 0, 0, 4, $l9, 0, 3815075513);
namespace\__storeI64($l13 + 64, 0);
namespace\__storeI32($l13 + 60, 0);
namespace\__storeI328($l13 + 54, 0);
namespace\__storeI64($l13 + 72, (namespace\__loadI64($l13 + 16)));
namespace\__storeI6432($l13 + 56, (namespace\__loadI64($l13)));
$l22 = ($l1 + 808) & 0xFFFFFFFF;
$l23 = ($l1 + 784) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === $l9))) { goto B66; }
$l10 = ($l8 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l24 = (namespace\__loadI3216U($l10 + 2));
namespace\__storeI3216($l13 + 52, $l24);
$l6 = (namespace\__loadI3216U($l10));
namespace\__storeI3216($l13 + 50, $l6);
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l10 = (namespace\__loadI32($l1 + 784));
$l7 = (namespace\__loadI64($l1 + 792));
$l18 = 0;
$l19 = 0;
$l6 = $l6 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l18))) { goto B87; }
if ((((namespace\__loadI3216U($l10)) !== $l6))) { goto B93; }
if ((((namespace\__loadI3216U((($l10 + 2) & 0xFFFFFFFF))) === ($l24 & 65535)))) { goto B92; }
B93:
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
$l10 = ($l10 + 6) & 0xFFFFFFFF;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
continue 1;
B92:
break;
}
$t25 = namespace\__loadI64($l1 + 816);
if ((!(($l18 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN)))) { goto B51; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l22)) + (($l19 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
goto B86;
B87:
$l10 = (F1464::run($l16, ($l13 + 50) & 0xFFFFFFFF));
F1125::run($l1);
$l19 = (namespace\f74($l23, 6, 1169921725));
namespace\__storeI3216($l19 + 4, (namespace\__loadI3216U($l13 + 54)));
namespace\__storeI32($l19, (namespace\__loadI32($l13 + 50)));
namespace\__storeI32((namespace\f74($l22, 4, 1169921725)), $l10);
B86:
namespace\__storeI32((namespace\f74(($l13 + 56) & 0xFFFFFFFF, 4, 3815075513)), $l10);
continue 1;
}
B66:
$l6 = (int)(((namespace\__loadI64($l13 + 72)) === 0));
$l18 = (namespace\__loadI64($l13 + 64));
$l19 = (namespace\__loadI32($l13 + 56));
B52:
$l10 = ($l1 + 688) & 0xFFFFFFFF;
$t38 = namespace\__loadI64($l1 + 832);
F2267::run($l10, $t38, ($l1 + 712) & 0xFFFFFFFF, $l2);
$t39 = namespace\__loadI32($l1 + 844);
F904::run($l10, 1245432, $t39);
namespace\f98($l10, 1093854, 16);
F1444::run($l10, $l4, $l5, 1245600);
if (((($l14 | $l15) === 0))) { goto B50; }
namespace\f98($l10, 1060660, 12);
if ((($l15 === 0))) { goto B150; }
F1813::run($l10, $l15);
namespace\f99($l10, 32);
B150:
F1813::run($l10, $l17);
if ((($l14 === 0))) { goto B157; }
namespace\f99($l10, 32);
F1813::run($l10, $l14);
B157:
namespace\f99($l10, 93);
goto B49;
B51:
namespace\f48(584960862, 25);
namespace\__trap();
B50:
F904::run($l10, 1247280, $l17);
B49:
if (((((int)(($l18 === 0))) === 0))) { goto B172; }
if (($l6)) { goto B175; }
namespace\f85($l19);
B175:
$t45 = namespace\__loadI32($l1 + 860);
F904::run($l10, 1246920, $t45);
goto B171;
B172:
$t46 = namespace\__loadI32($l1 + 852);
F904::run($l10, 1246464, $t46);
$t47 = namespace\__loadI32($l1 + 856);
F904::run($l10, 1244928, $t47);
F2032::run($l10, 1246632, 1245312, $l19, $l18);
if (($l6)) { goto B189; }
namespace\f85($l19);
B189:
namespace\f98($l10, 1068101, 3);
B171:
if (((((((namespace\__loadI328U($l1 + 560)) + 4294967295) & 0xFFFFFFFF) & 255) > 5))) { goto B196; }
namespace\f98($l10, 1067941, 58);
B196:
if ((((namespace\__loadI328U($l1 + 864)) !== 1))) { goto B202; }
$t53 = namespace\__loadI64($l1 + 368);
F1422::run($l10, 1247448, $t53);
$l18 = (namespace\__loadI64($l1 + 664));
namespace\__storeI64($l1 + 664, 0);
$l7 = (namespace\__loadI64($l1 + 672));
namespace\__storeI64($l1 + 672, 0);
$l21 = (namespace\__loadI64($l1 + 680));
namespace\__storeI64($l1 + 680, 0);
namespace\__storeI64($l13 + 40, $l21);
namespace\__storeI64($l13 + 32, $l7);
namespace\__storeI64($l13 + 24, $l18);
$l19 = (namespace\f74(($l1 + 360) & 0xFFFFFFFF, 40, 3815075513));
namespace\__storeI328($l19 + 32, 0);
namespace\__storeI32($l19 + 28, 0);
namespace\__storeI32($l19 + 24, $l2);
namespace\__storeI64($l19 + 16, (namespace\__loadI64($l13 + 40)));
namespace\__storeI64($l19 + 8, (namespace\__loadI64($l13 + 32)));
namespace\__storeI64($l19, (namespace\__loadI64($l13 + 24)));
B202:
if ((($l12 === 0))) { goto B233; }
F901::run($l10, 1245744, $l11, $l12);
goto B232;
B233:
if ((($l20 === 0))) { goto B232; }
F904::run($l10, 1247424, $l20);
B232:
namespace\f98($l10, 1094094, 11);
if (((($l3 & 1) === 0))) { goto B244; }
namespace\__storeI32((namespace\f74(($l1 + 736) & 0xFFFFFFFF, 4, 3815075513)), $l2);
namespace\__storeF64((namespace\f74(($l1 + 760) & 0xFFFFFFFF, 8, 3815075513)), $l5);
B244:
namespace\__storeI32($l0 + 8, $l20);
namespace\__storeI32($l0 + 4, $l14);
namespace\__storeI32($l0, $l15);
$__bloodpdfEngineG0 = ($l13 + 80) & 0xFFFFFFFF;
}
}
