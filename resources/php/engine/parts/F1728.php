<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1728 {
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
$l12 = ($__bloodpdfEngineG0 - 864) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
namespace\__fill($__bloodpdfEngineM, ($l12 + 544) & 0xFFFFFFFF, 0, 48);
namespace\__fill($__bloodpdfEngineM, ($l12 + 264) & 0xFFFFFFFF, 0, 48);
$l13 = 0;
$l14 = 0;
$l15 = (namespace\__loadI64($l1 + 8));
if ((($l15 === 0))) { goto B30; }
namespace\f73(($l12 + 8) & 0xFFFFFFFF, 0, 0, 0, 112, $l15, 0, 140886807);
$l13 = (namespace\__loadI32($l12 + 8));
$l14 = (namespace\__loadI64($l12 + 24));
B30:
$l16 = ((($l12 + 32) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l17 = ((($l12 + 264) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
namespace\__store24($l12 + 840, $l14, 0, $l13);
$l18 = ($l11 + 1) & 0xFFFFFFFF;
$l19 = (int)(($l18 === 0));
$l20 = ((($l12 + 616) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l21 = ($l12 + 192) & 0xFFFFFFFF;
$l22 = ($l12 + 168) & 0xFFFFFFFF;
$l23 = ((($l12 + 544) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l24 = ((($l12 + 728) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l25 = (namespace\__loadI64($l1 + 16));
$l26 = (namespace\__loadI32($l1));
$l27 = (int)(($l18 > 255));
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l15))) { goto B69; }
namespace\__copy($__bloodpdfEngineM, ($l12 + 616) & 0xFFFFFFFF, ($l26 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF, 112);
if ((($l25 !== 0))) { goto B73; }
F424::run(($l12 + 616) & 0xFFFFFFFF);
B73:
namespace\__copy($__bloodpdfEngineM, ($l12 + 728) & 0xFFFFFFFF, ($l12 + 616) & 0xFFFFFFFF, 112);
$l1 = 2294967296;
$l13 = (namespace\__loadI32($l12 + 708));
if ((($l13 === 4294967295))) { goto B80; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B80; }
$l1 = (namespace\__loadI32((($l4 + ((($l13 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656));
B80:
$t12 = namespace\__loadI64($l2 + 264);
$l28 = (namespace\__loadI32($l12 + 812));
if ((!(($l28 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { goto B68; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l29 = (int)(($l1 !== 2294967296));
$l13 = ($l29) ? $l1 : 0;
if (((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) > namespace\__s32(4294967295)))) { goto B96; }
$t16 = namespace\__loadI32($l6);
$l30 = (namespace\__loadI64($l6 + 8));
F1738::run($l7, $l13, ($l12 + 616) & 0xFFFFFFFF, (($l30 === 0)) ? 1299584 : $t16, $l30);
continue 1;
B96:
if ((($l13 === 0))) { goto B107; }
$t19 = namespace\__loadI32($l6);
$l30 = (namespace\__loadI64($l6 + 8));
F1738::run($l10, $l13, ($l12 + 616) & 0xFFFFFFFF, (($l30 === 0)) ? 1299584 : $t19, $l30);
continue 1;
B107:
$l13 = ((namespace\__loadI32($l2 + 256)) + ((($l28 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = (F1739::run($l13, $l1));
$l28 = 1;
if ((((namespace\__loadI328U($l12 + 834)) !== 11))) { goto B121; }
$t25 = namespace\__loadI328U($l13 + 3103);
$l28 = $l29 | ($l1 | ((int)(($t25 === 0))));
B121:
if (($l29)) { goto B130; }
$t27 = namespace\__loadI328U((($l13 + 3060) & 0xFFFFFFFF));
if ((($l28 & (22 >> ($t27 & 31))) & 1)) { goto B130; }
if (($l1 & 1)) { goto B64; }
$l30 = (namespace\__loadI64($l12 + 768));
if ((((namespace\__loadI328U($l13 + 3111)) === 0))) { goto B128; }
if (((((int)(($l30 === 0))) === 0))) { goto B129; }
goto B63;
B130:
$t34 = namespace\__loadI64($l12 + 768);
if ((($l1 | ((int)(($t34 === 0)))) & 1)) { goto B64; }
if (($l19)) { goto B67; }
if (($l27)) { goto B64; }
namespace\__zero24($l12 + 592);
F1740::run(($l12 + 544) & 0xFFFFFFFF, ($l12 + 728) & 0xFFFFFFFF, $l13, $l2, $l3, $l4, $l5, $l6, $l7, ($l12 + 592) & 0xFFFFFFFF, $l10, $l11);
$l30 = (namespace\__loadI64($l23));
namespace\__storeI64($l23, 0);
$l31 = (namespace\__loadI64($l23 + 8));
namespace\__storeI64($l23 + 8, 0);
$l32 = (namespace\__loadI64($l23 + 16));
namespace\__storeI64($l23 + 16, 0);
namespace\__storeI64($l12 + 536, (namespace\__loadI64($l12 + 560)));
namespace\__storeI64($l12 + 528, (namespace\__loadI64($l12 + 552)));
namespace\__storeI64($l12 + 520, (namespace\__loadI64($l12 + 544)));
namespace\__storeI64($l12 + 544, 0);
namespace\__storeI64($l12 + 552, 0);
namespace\__storeI64($l12 + 560, 0);
namespace\__storeI64($l12 + 496, $l30);
namespace\__storeI64($l12 + 504, $l31);
namespace\__storeI64($l12 + 512, $l32);
namespace\__copy($__bloodpdfEngineM, ($l12 + 32) & 0xFFFFFFFF, ($l12 + 728) & 0xFFFFFFFF, 112);
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l16, (namespace\__loadI64($l6)));
F1741::run($l16);
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l12 + 536)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l12 + 528)));
namespace\__storeI64($l22, (namespace\__loadI64($l12 + 520)));
namespace\__storeI64($l21, (namespace\__loadI64($l12 + 496)));
namespace\__storeI64($l21 + 8, (namespace\__loadI64($l12 + 504)));
namespace\__storeI64($l21 + 16, (namespace\__loadI64($l12 + 512)));
F1721::run($l9, ($l12 + 32) & 0xFFFFFFFF);
$l31 = (namespace\__loadI64($l12 + 608));
$l32 = (namespace\__loadI64($l12 + 600));
$l30 = $l32;
$l13 = (namespace\__loadI32($l12 + 592));
$l1 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === 0))) { goto B208; }
namespace\__copy($__bloodpdfEngineM, ($l12 + 312) & 0xFFFFFFFF, $l1, 184);
F1721::run($l9, ($l12 + 312) & 0xFFFFFFFF);
$l30 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
$l1 = ($l1 + 184) & 0xFFFFFFFF;
continue 1;
}
B208:
$l30 = (namespace\__loadI64(0 + 1299352));
$l33 = $l30 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l33 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1)))) | ($l30 & -4294967296));
F1731::run($l13, ($l13) ? ((($l31 === 0)) ? $l32 : 0) : $l32, $l31);
namespace\__storeI6432(0 + 1299352, $l30);
continue 1;
B129:
if (($l19)) { goto B66; }
if (($l27)) { goto B63; }
F1740::run(($l12 + 264) & 0xFFFFFFFF, ($l12 + 728) & 0xFFFFFFFF, $l13, $l2, $l3, $l4, $l5, $l6, $l7, $l9, $l10, $l11);
goto B62;
B128:
if ((($l30 === 0))) { goto B235; }
if (($l19)) { goto B65; }
if (($l27)) { goto B235; }
$l1 = (F1716::run(($l12 + 616) & 0xFFFFFFFF, $l13, $l3, $l4, $l5, $l6));
F1728::run($l24, $l20, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l18);
namespace\f150(0, 0, 0);
if (((($l1 & 1) === 0))) { goto B235; }
$l30 = (namespace\__loadI64($l6 + 8));
if ((($l30 === 0))) { goto B235; }
namespace\__storeI64($l6 + 8, (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1)));
B235:
namespace\f439(($l12 + 840) & 0xFFFFFFFF, ($l12 + 728) & 0xFFFFFFFF);
continue 1;
B69:
$l14 = (namespace\__loadI64(0 + 1299352));
$l30 = $l14 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l30 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1)))) | ($l14 & -4294967296));
namespace\f150($l26, ($l26) ? ((($l25 === 0)) ? $l15 : 0) : $l15, $l25);
namespace\__storeI6432(0 + 1299352, $l14);
namespace\__storeI64($l0, (namespace\__loadI64($l12 + 840)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l12 + 848)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l12 + 856)));
$__bloodpdfEngineG0 = ($l12 + 864) & 0xFFFFFFFF;
return;
B68:
namespace\f48(70443403, 21);
namespace\__trap();
B67:
namespace\f45(70443403, 87);
namespace\__trap();
B66:
namespace\f45(70443403, 143);
namespace\__trap();
B65:
namespace\f45(70443403, 183);
namespace\__trap();
B64:
$t71 = namespace\__loadI32($l6);
$l30 = (namespace\__loadI64($l6 + 8));
F1742::run($l9, ($l12 + 616) & 0xFFFFFFFF, (($l30 === 0)) ? 1299584 : $t71, $l30);
continue 1;
B63:
namespace\__fill($__bloodpdfEngineM, ($l12 + 264) & 0xFFFFFFFF, 0, 48);
B62:
$l30 = (namespace\__loadI64($l17));
namespace\__storeI64($l17, 0);
$l31 = (namespace\__loadI64($l17 + 8));
namespace\__storeI64($l17 + 8, 0);
$l32 = (namespace\__loadI64($l17 + 16));
namespace\__storeI64($l17 + 16, 0);
namespace\__storeI64($l12 + 256, (namespace\__loadI64($l12 + 280)));
namespace\__storeI64($l12 + 248, (namespace\__loadI64($l12 + 272)));
namespace\__storeI64($l12 + 240, (namespace\__loadI64($l12 + 264)));
namespace\__storeI64($l12 + 264, 0);
namespace\__storeI64($l12 + 272, 0);
namespace\__storeI64($l12 + 280, 0);
namespace\__storeI64($l12 + 216, $l30);
namespace\__storeI64($l12 + 224, $l31);
namespace\__storeI64($l12 + 232, $l32);
namespace\__copy($__bloodpdfEngineM, ($l12 + 32) & 0xFFFFFFFF, ($l12 + 728) & 0xFFFFFFFF, 112);
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l16, (namespace\__loadI64($l6)));
F1741::run($l16);
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l12 + 256)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l12 + 248)));
namespace\__storeI64($l22, (namespace\__loadI64($l12 + 240)));
namespace\__storeI64($l21, (namespace\__loadI64($l12 + 216)));
namespace\__storeI64($l21 + 8, (namespace\__loadI64($l12 + 224)));
namespace\__storeI64($l21 + 16, (namespace\__loadI64($l12 + 232)));
F1721::run($l8, ($l12 + 32) & 0xFFFFFFFF);
continue 1;
}
}
}
