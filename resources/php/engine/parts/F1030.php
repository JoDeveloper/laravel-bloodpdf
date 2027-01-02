<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1030 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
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
$l13 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
namespace\__zero24($l13 + 232);
$t0 = namespace\__loadI64($l2 + 8);
$l14 = (\is_int($v64 = $t0 + 1) ? $v64 : namespace\__add64($t0, 1));
$l15 = ((namespace\__loadI32($l2)) + 4294967216) & 0xFFFFFFFF;
$l16 = ($l13 + 56) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
if ((($l14 === 0))) { goto B32; }
$l15 = ($l15 + 80) & 0xFFFFFFFF;
if (((((namespace\f66($l15, 1241568)) & 1) === 0))) { continue 1; }
break;
}
F597::run(($l13 + 16) & 0xFFFFFFFF, $l5, $l4);
$l14 = (namespace\__loadI64($l5 + 264));
$l17 = (namespace\__loadI64($l5 + 216));
$l18 = (namespace\__loadI64($l13 + 16));
if (((($l18 & 255) !== 1))) { goto B30; }
$l18 = (($l18 >> 32) & 4294967295);
$t9 = namespace\__loadI64($l5 + 168);
if (((($l18 ^ \PHP_INT_MIN) < ($t9 ^ \PHP_INT_MIN)))) { goto B31; }
namespace\f48(1743460192, 18);
namespace\__trap();
B32:
namespace\__storeI328($l5 + 276, 1);
$t11 = F1027::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, ($l13 + 232) & 0xFFFFFFFF, 0, $l12);
$t12 = namespace\__loadI32($l13 + 232);
$t13 = namespace\__loadI64($l13 + 240);
$t14 = namespace\__loadI64($l13 + 248);
F482::run($t12, $t13, $t14);
namespace\__storeI328($l5 + 276, 0);
goto B24;
B31:
$t15 = namespace\__loadI64($l5 + 192);
if ((!(($l18 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN)))) { goto B28; }
namespace\__storeI328($l13 + 224, 1);
namespace\__storeI64($l13 + 208, $l14);
namespace\__storeI64($l13 + 200, $l17);
$t17 = namespace\__loadI32($l5 + 184);
$l15 = ((($l18 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
namespace\__storeI32($l13 + 220, (namespace\__loadI32((($t17 + $l15) & 0xFFFFFFFF))));
namespace\__storeI32($l13 + 216, (namespace\__loadI32((((namespace\__loadI32($l5 + 160)) + $l15) & 0xFFFFFFFF))));
goto B29;
B30:
namespace\__storeI64($l13 + 216, 0);
namespace\__storeI64($l13 + 208, $l14);
namespace\__storeI64($l13 + 200, $l17);
namespace\__storeI328($l13 + 224, 0);
B29:
namespace\__storeI64($l13 + 280, 0);
namespace\__storeI64($l13 + 288, 0);
namespace\__storeI64($l13 + 296, 0);
F597::run($l13, $l5, $l4);
$l14 = 1;
$l19 = 0;
$l18 = 0;
$l20 = 0;
$l21 = 0;
$l17 = (namespace\__loadI64($l13));
if (((($l17 & 255) !== 1))) { goto B98; }
$l17 = (($l17 >> 32) & 4294967295);
$t23 = namespace\__loadI64($l5 + 168);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN)))) { goto B26; }
$t25 = namespace\__loadI64($l5 + 192);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN)))) { goto B27; }
$t27 = namespace\__loadI32($l5 + 160);
$l22 = ((($l17 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32((($t27 + $l22) & 0xFFFFFFFF)));
$l18 = $l15;
$l15 = (($l15 * 24) & 0xFFFFFFFF);
$l17 = (namespace\__loadI6432U((((namespace\__loadI32($l5 + 184)) + $l22) & 0xFFFFFFFF)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === 0))) { goto B119; }
$t32 = namespace\__loadI64($l5 + 216);
if ((!(($l18 ^ \PHP_INT_MIN) < ($t32 ^ \PHP_INT_MIN)))) { goto B25; }
$l22 = ((namespace\__loadI32($l5 + 208)) + $l15) & 0xFFFFFFFF;
namespace\__storeI64($l13 + 256, (namespace\__loadI64($l22)));
namespace\__storeI64($l13 + 264, (namespace\__loadI64($l22 + 8)));
$l19 = (namespace\__loadI64($l22 + 16));
namespace\__storeI64($l13 + 272, $l19);
if ((($l19 > 0))) { goto B137; }
if ((($l19 !== -5764607523034234880))) { goto B136; }
B137:
namespace\f115(($l13 + 256) & 0xFFFFFFFF);
B136:
$l22 = (namespace\f69(($l13 + 280) & 0xFFFFFFFF, 24, 719221063));
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l13 + 272)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l13 + 264)));
namespace\__storeI64($l22, (namespace\__loadI64($l13 + 256)));
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : namespace\__add64($l17, -1));
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
$l15 = ($l15 + 24) & 0xFFFFFFFF;
continue 1;
}
B119:
$l19 = (namespace\__loadI64($l13 + 296));
$l18 = (namespace\__loadI64($l13 + 288));
$l20 = (namespace\__loadI32($l13 + 284));
$l21 = (namespace\__loadI32($l13 + 280));
B98:
$l23 = ($l13 + 120) & 0xFFFFFFFF;
$l22 = ((($l13 + 32) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l15 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B171; }
F1038::run(($l13 + 112) & 0xFFFFFFFF, $l5, $l15);
if ((((namespace\__loadI328U($l13 + 112)) === 0))) { goto B178; }
$l24 = (namespace\__loadI328U($l13 + 192));
F1010::run($l23);
if (((($l24 & 1) === 0))) { goto B177; }
B178:
$l17 = (namespace\__loadI64($l15 + 16));
namespace\__storeI64($l13 + 48, $l17);
namespace\__storeI64($l13 + 40, (namespace\__loadI64($l15 + 8)));
namespace\__storeI64($l13 + 32, (namespace\__loadI64($l15)));
if ((($l17 > 0))) { goto B196; }
if ((($l17 !== -5764607523034234880))) { goto B195; }
B196:
namespace\f115(($l13 + 32) & 0xFFFFFFFF);
B195:
namespace\__storeI64($l16 + 16, (namespace\__loadI64((($l15 + 40) & 0xFFFFFFFF))));
namespace\__storeI64($l16 + 8, (namespace\__loadI64((($l15 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l16, (namespace\__loadI64((($l15 + 24) & 0xFFFFFFFF))));
$l17 = (namespace\__loadI64($l13 + 72));
if ((($l17 > 0))) { goto B211; }
if ((($l17 !== -5764607523034234880))) { goto B210; }
B211:
namespace\f115($l16);
B210:
namespace\__storeI328($l22 + 24, 0);
namespace\__zero24($l22);
$t64 = namespace\f69($l2, 80, 3618188365);
namespace\__copy($__bloodpdfEngineM, $t64, ($l13 + 32) & 0xFFFFFFFF, 80);
B177:
$l14 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
$l15 = ($l15 + 48) & 0xFFFFFFFF;
continue 1;
}
B171:
if ((((namespace\__loadI328U($l5 + 128)) !== 1))) { goto B233; }
F1039::run(($l5 + 128) & 0xFFFFFFFF);
B233:
namespace\__storeI64($l5 + 152, $l19);
namespace\__storeI64($l5 + 144, $l18);
namespace\__storeI32($l5 + 140, $l20);
namespace\__storeI32($l5 + 136, $l21);
namespace\__storeI328($l5 + 128, 1);
$t67 = F1027::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, ($l13 + 232) & 0xFFFFFFFF, 0, $l12);
$t68 = namespace\__loadI32($l13 + 232);
$t69 = namespace\__loadI64($l13 + 240);
$t70 = namespace\__loadI64($l13 + 248);
F482::run($t68, $t69, $t70);
$l15 = (namespace\__loadI328U($l5 + 128));
namespace\__storeI328($l5 + 128, 0);
if ((($l15 === 0))) { goto B252; }
$l17 = (namespace\__loadI64($l5 + 152));
$l15 = (namespace\__loadI32($l5 + 136));
$l14 = (namespace\__loadI64($l5 + 144));
F1040::run($l5, $l4, ($l13 + 200) & 0xFFFFFFFF, (($l14 === 0)) ? 1299584 : $l15, $l14);
namespace\f315($l15, $l14, $l17);
goto B24;
B252:
F1040::run($l5, $l4, ($l13 + 200) & 0xFFFFFFFF, 1299584, 0);
namespace\f315(0, 0, 0);
goto B24;
B28:
namespace\f48(1743460192, 14);
namespace\__trap();
B27:
namespace\f48(359610531, 21);
namespace\__trap();
B26:
namespace\f48(359610531, 14);
namespace\__trap();
B25:
namespace\f48(359610531, 27);
namespace\__trap();
B24:
$__bloodpdfEngineG0 = ($l13 + 304) & 0xFFFFFFFF;
}
}
