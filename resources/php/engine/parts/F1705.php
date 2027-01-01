<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1705 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l12 = ($__bloodpdfEngineG0 - 832) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
namespace\__fill($__bloodpdfEngineM, ($l12 + 528) & 0xFFFFFFFF, 0, 48);
namespace\__fill($__bloodpdfEngineM, ($l12 + 256) & 0xFFFFFFFF, 0, 48);
$l13 = 0;
$l14 = 0;
$l15 = (namespace\__loadI64($l1 + 8));
if ((($l15 === 0))) { goto B30; }
namespace\f78(($l12 + 8) & 0xFFFFFFFF, 0, 0, 0, 104, $l15, 0, 140886807);
$l13 = (namespace\__loadI32($l12 + 8));
$l14 = (namespace\__loadI64($l12 + 24));
B30:
$l16 = ((($l12 + 32) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l17 = ((($l12 + 256) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
namespace\__store24($l12 + 808, $l14, 0, $l13);
$l18 = ($l11 + 1) & 0xFFFFFFFF;
$l19 = (int)(($l18 === 0));
$l20 = ((($l12 + 600) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l21 = ($l12 + 184) & 0xFFFFFFFF;
$l22 = ($l12 + 160) & 0xFFFFFFFF;
$l23 = ((($l12 + 528) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l24 = ((($l12 + 704) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l25 = (namespace\__loadI64($l1 + 16));
$l26 = (namespace\__loadI32($l1));
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l15))) { goto B68; }
namespace\__copy($__bloodpdfEngineM, ($l12 + 600) & 0xFFFFFFFF, ($l26 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, 104);
if ((($l25 !== 0))) { goto B72; }
F331::run(($l12 + 600) & 0xFFFFFFFF);
B72:
namespace\__copy($__bloodpdfEngineM, ($l12 + 704) & 0xFFFFFFFF, ($l12 + 600) & 0xFFFFFFFF, 104);
$l1 = 2294967296;
$l13 = (namespace\__loadI32($l12 + 692));
if ((($l13 === 4294967295))) { goto B79; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B79; }
$l1 = (namespace\__loadI32((((($l4 + ((($l13 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF)));
B79:
$t12 = namespace\__loadI64($l2 + 264);
$l27 = (namespace\__loadI32($l12 + 788));
if ((!(($l27 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { goto B67; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l28 = (int)(($l1 !== 2294967296));
$l13 = ($l28) ? $l1 : 0;
if (((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) > namespace\__s32(4294967295)))) { goto B95; }
$t16 = namespace\__loadI32($l6);
$l29 = (namespace\__loadI64($l6 + 8));
F1714::run($l7, $l13, ($l12 + 600) & 0xFFFFFFFF, (($l29 === 0)) ? 1299072 : $t16, $l29);
continue 1;
B95:
if ((($l13 === 0))) { goto B106; }
$t19 = namespace\__loadI32($l6);
$l29 = (namespace\__loadI64($l6 + 8));
F1714::run($l10, $l13, ($l12 + 600) & 0xFFFFFFFF, (($l29 === 0)) ? 1299072 : $t19, $l29);
continue 1;
B106:
$l13 = ((namespace\__loadI32($l2 + 256)) + ((($l27 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l27 = (F1666::run($l13, $l1));
$l1 = 1;
if ((((namespace\__loadI328U($l12 + 806)) !== 11))) { goto B120; }
$t25 = namespace\__loadI328U($l13 + 3079);
$l1 = $l28 | ($l27 | ((int)(($t25 === 0))));
B120:
$l30 = (namespace\__loadI328U((($l13 + 3036) & 0xFFFFFFFF)));
if (((((($l30 + 4294967295) & 0xFFFFFFFF) & 255) < 2))) { goto B127; }
$l1 = $l1 & ((int)((($l30 & 255) === 4)));
B127:
if (($l28)) { goto B136; }
if (($l1 & 1)) { goto B136; }
if (($l27 & 1)) { goto B63; }
$l29 = (namespace\__loadI64($l12 + 744));
if ((((namespace\__loadI328U($l13 + 3087)) === 0))) { goto B134; }
if (((((int)(($l29 === 0))) === 0))) { goto B135; }
goto B62;
B136:
$t35 = namespace\__loadI64($l12 + 744);
if ((($l27 | ((int)(($t35 === 0)))) & 1)) { goto B63; }
if (($l19)) { goto B66; }
if ((($l18 > 255))) { goto B63; }
namespace\__zero24($l12 + 576);
F1715::run(($l12 + 528) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF, $l13, $l2, $l3, $l4, $l5, $l6, $l7, ($l12 + 576) & 0xFFFFFFFF, $l10, $l11);
$l29 = (namespace\__loadI64($l23));
namespace\__storeI64($l23, 0);
$l31 = (namespace\__loadI64($l23 + 8));
namespace\__storeI64($l23 + 8, 0);
$l32 = (namespace\__loadI64($l23 + 16));
namespace\__storeI64($l23 + 16, 0);
namespace\__storeI64($l12 + 520, (namespace\__loadI64($l12 + 544)));
namespace\__storeI64($l12 + 512, (namespace\__loadI64($l12 + 536)));
namespace\__storeI64($l12 + 504, (namespace\__loadI64($l12 + 528)));
namespace\__storeI64($l12 + 528, 0);
namespace\__storeI64($l12 + 536, 0);
namespace\__storeI64($l12 + 544, 0);
namespace\__storeI64($l12 + 480, $l29);
namespace\__storeI64($l12 + 488, $l31);
namespace\__storeI64($l12 + 496, $l32);
namespace\__copy($__bloodpdfEngineM, ($l12 + 32) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF, 104);
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l16, (namespace\__loadI64($l6)));
F1716::run($l16);
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l12 + 520)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l12 + 512)));
namespace\__storeI64($l22, (namespace\__loadI64($l12 + 504)));
namespace\__storeI64($l21, (namespace\__loadI64($l12 + 480)));
namespace\__storeI64($l21 + 8, (namespace\__loadI64($l12 + 488)));
namespace\__storeI64($l21 + 16, (namespace\__loadI64($l12 + 496)));
F1668::run($l9, ($l12 + 32) & 0xFFFFFFFF);
$l31 = (namespace\__loadI64($l12 + 592));
$l32 = (namespace\__loadI64($l12 + 584));
$l29 = $l32;
$l13 = (namespace\__loadI32($l12 + 576));
$l1 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === 0))) { goto B213; }
namespace\__copy($__bloodpdfEngineM, ($l12 + 304) & 0xFFFFFFFF, $l1, 176);
F1668::run($l9, ($l12 + 304) & 0xFFFFFFFF);
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
$l1 = ($l1 + 176) & 0xFFFFFFFF;
continue 1;
}
B213:
$l29 = (namespace\__loadI64(0 + 1298840));
$l33 = $l29 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l33 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1)))) | ($l29 & -4294967296));
F1707::run($l13, ($l13) ? ((($l31 === 0)) ? $l32 : 0) : $l32, $l31);
namespace\__storeI6432(0 + 1298840, $l29);
continue 1;
B135:
if (($l19)) { goto B65; }
if ((($l18 > 255))) { goto B62; }
F1715::run(($l12 + 256) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF, $l13, $l2, $l3, $l4, $l5, $l6, $l7, $l9, $l10, $l11);
goto B61;
B134:
if ((($l29 === 0))) { goto B240; }
if (($l19)) { goto B64; }
if ((($l18 > 255))) { goto B240; }
$l1 = (F1667::run(($l12 + 600) & 0xFFFFFFFF, $l13, $l3, $l4, $l5, $l6));
F1705::run($l24, $l20, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l18);
namespace\f154(0, 0, 0);
if (((($l1 & 1) === 0))) { goto B240; }
$l29 = (namespace\__loadI64($l6 + 8));
if ((($l29 === 0))) { goto B240; }
namespace\__storeI64($l6 + 8, (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1)));
B240:
namespace\f474(($l12 + 808) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF);
continue 1;
B68:
$l14 = (namespace\__loadI64(0 + 1298840));
$l29 = $l14 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l29 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1)))) | ($l14 & -4294967296));
namespace\f154($l26, ($l26) ? ((($l25 === 0)) ? $l15 : 0) : $l15, $l25);
namespace\__storeI6432(0 + 1298840, $l14);
namespace\__storeI64($l0, (namespace\__loadI64($l12 + 808)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l12 + 816)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l12 + 824)));
$__bloodpdfEngineG0 = ($l12 + 832) & 0xFFFFFFFF;
return;
B67:
namespace\f48(70443403, 21);
namespace\__trap();
B66:
namespace\f45(70443403, 87);
namespace\__trap();
B65:
namespace\f45(70443403, 143);
namespace\__trap();
B64:
namespace\f45(70443403, 183);
namespace\__trap();
B63:
$t72 = namespace\__loadI32($l6);
$l29 = (namespace\__loadI64($l6 + 8));
F1665::run($l9, ($l12 + 600) & 0xFFFFFFFF, (($l29 === 0)) ? 1299072 : $t72, $l29);
continue 1;
B62:
namespace\__fill($__bloodpdfEngineM, ($l12 + 256) & 0xFFFFFFFF, 0, 48);
B61:
$l29 = (namespace\__loadI64($l17));
namespace\__storeI64($l17, 0);
$l31 = (namespace\__loadI64($l17 + 8));
namespace\__storeI64($l17 + 8, 0);
$l32 = (namespace\__loadI64($l17 + 16));
namespace\__storeI64($l17 + 16, 0);
namespace\__storeI64($l12 + 248, (namespace\__loadI64($l12 + 272)));
namespace\__storeI64($l12 + 240, (namespace\__loadI64($l12 + 264)));
namespace\__storeI64($l12 + 232, (namespace\__loadI64($l12 + 256)));
namespace\__storeI64($l12 + 256, 0);
namespace\__storeI64($l12 + 264, 0);
namespace\__storeI64($l12 + 272, 0);
namespace\__storeI64($l12 + 208, $l29);
namespace\__storeI64($l12 + 216, $l31);
namespace\__storeI64($l12 + 224, $l32);
namespace\__copy($__bloodpdfEngineM, ($l12 + 32) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF, 104);
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l16, (namespace\__loadI64($l6)));
F1716::run($l16);
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l12 + 248)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l12 + 240)));
namespace\__storeI64($l22, (namespace\__loadI64($l12 + 232)));
namespace\__storeI64($l21, (namespace\__loadI64($l12 + 208)));
namespace\__storeI64($l21 + 8, (namespace\__loadI64($l12 + 216)));
namespace\__storeI64($l21 + 16, (namespace\__loadI64($l12 + 224)));
F1668::run($l8, ($l12 + 32) & 0xFFFFFFFF);
continue 1;
}
}
}
