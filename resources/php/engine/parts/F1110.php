<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1110 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l4 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F1024::run(($l4 + 120) & 0xFFFFFFFF, $l2, 44);
$l5 = (namespace\__loadI64($l4 + 136));
$l6 = (namespace\__loadI32($l4 + 120));
$l7 = (namespace\__loadI64($l4 + 128));
if ((($l7 === 0))) { goto B30; }
$l8 = ($l0 + 1080) & 0xFFFFFFFF;
$l9 = ($l0 + 1232) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l0 + 2536));
$l11 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l12 = ((($l4 + 264) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l13 = ((($l4 + 312) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l14 = (namespace\__loadI32($l0 + 2528));
$l2 = 4294967160;
$l15 = ($l1 + 4294967260) & 0xFFFFFFFF;
$l16 = (int)(($l1 === 4294967294));
$l17 = (int)(($l1 === 158));
$l18 = ($l0 + 3034) & 0xFFFFFFFF;
$l19 = 0;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l20))) { goto B30; }
$l1 = ($l6 + (namespace\__mul32((($l19 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t7 = $l15;
if ($t7 === 0) { goto B67; } elseif ($t7 === 1) { goto B66; } elseif ($t7 === 2) { goto B65; } else { goto B68; }
B68:
if (($l16)) { goto B63; }
if ((($l17 === 0))) { goto B56; }
namespace\f65(($l4 + 48) & 0xFFFFFFFF, $l1);
$l21 = (namespace\__loadI64($l4 + 64));
namespace\__storeI64($l4 + 232, $l21);
namespace\__storeI64($l4 + 224, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l4 + 216, (namespace\__loadI64($l4 + 48)));
F884::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l4 + 40));
$l23 = (namespace\__loadI64($l4 + 32));
$l1 = (namespace\__loadI32($l4 + 28));
$l24 = (namespace\__loadI32($l4 + 24));
if ((($l21 < 1))) { goto B93; }
namespace\f64(($l4 + 216) & 0xFFFFFFFF);
B93:
namespace\__storeI64($l4 + 200, $l23);
namespace\__storeI32($l4 + 196, $l1);
namespace\__storeI32($l4 + 192, $l24);
namespace\__storeI64($l4 + 208, $l22);
$l1 = (F1065::run(($l4 + 192) & 0xFFFFFFFF)) & 255;
if ((($l22 < 1))) { goto B104; }
namespace\f64(($l4 + 192) & 0xFFFFFFFF);
B104:
if ((($l1 === 3))) { goto B56; }
if (((((int)(($l20 === 0))) === 0))) { goto B64; }
namespace\__storeI328($l0 + 3110, $l1);
goto B56;
B67:
F1068::run(($l4 + 360) & 0xFFFFFFFF, $l1, $l3);
if ((($l20 === 0))) { goto B58; }
if ((namespace\__ltu64(((\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1))), $l10))) { goto B57; }
namespace\f48(936793786, 41);
namespace\__trap();
B66:
F1067::run(($l4 + 312) & 0xFFFFFFFF, $l1, $l3, 0.0);
namespace\__storeI64($l12, (namespace\__loadI64($l13)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l13 + 8)));
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l13 + 16)));
namespace\__storeI64($l4 + 280, (namespace\__loadI64($l4 + 328)));
namespace\__storeI64($l4 + 272, (namespace\__loadI64($l4 + 320)));
namespace\__storeI64($l4 + 264, (namespace\__loadI64($l4 + 312)));
if ((($l20 === 0))) { goto B60; }
if ((namespace\__ltu64(((\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1))), $l10))) { goto B59; }
namespace\f48(936793786, 71);
namespace\__trap();
B65:
F884::run($l4, $l1);
namespace\__storeI64($l4 + 256, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l4 + 248, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l4 + 240, (namespace\__loadI64($l4)));
$l22 = (F1061::run(($l4 + 240) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l4 + 256)) < 1))) { goto B153; }
namespace\f64(($l4 + 240) & 0xFFFFFFFF);
B153:
if (((($l22 & 255) !== 1))) { goto B56; }
$l1 = (($l22 & 0xFFFFFFFF)) >> (8 & 31);
if (((((int)(($l20 === 0))) === 0))) { goto B162; }
namespace\__storeI3216($l0 + 3032, $l1);
namespace\__storeI328($l18, $l1 >> (16 & 31));
goto B56;
B162:
if ((namespace\__ltu64(((\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1))), $l10))) { goto B61; }
namespace\f48(936793786, 97);
namespace\__trap();
B64:
if ((namespace\__ltu64(((\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1))), $l10))) { goto B62; }
namespace\f48(936793786, 125);
namespace\__trap();
B63:
namespace\f65(($l4 + 96) & 0xFFFFFFFF, $l1);
$l21 = (namespace\__loadI64($l4 + 112));
namespace\__storeI64($l4 + 184, $l21);
namespace\__storeI64($l4 + 176, (namespace\__loadI64($l4 + 104)));
namespace\__storeI64($l4 + 168, (namespace\__loadI64($l4 + 96)));
F884::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l4 + 88));
$l23 = (namespace\__loadI64($l4 + 80));
$l1 = (namespace\__loadI32($l4 + 76));
$l24 = (namespace\__loadI32($l4 + 72));
if ((($l21 < 1))) { goto B196; }
namespace\f64(($l4 + 168) & 0xFFFFFFFF);
B196:
namespace\__storeI64($l4 + 152, $l23);
namespace\__storeI32($l4 + 148, $l1);
namespace\__storeI32($l4 + 144, $l24);
namespace\__storeI64($l4 + 160, $l22);
$l1 = (F1906::run(($l4 + 144) & 0xFFFFFFFF)) & 255;
if ((($l22 < 1))) { goto B207; }
namespace\f64(($l4 + 144) & 0xFFFFFFFF);
B207:
if ((($l1 === 4))) { goto B56; }
if (((((int)(($l20 === 0))) === 0))) { goto B214; }
namespace\__storeI328($l0 + 3109, $l1);
goto B56;
B214:
if ((namespace\__ltu64(((\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1))), $l10))) { goto B220; }
namespace\f48(936793786, 153);
namespace\__trap();
B220:
if ((((namespace\__loadI64($l0 + 2544)) !== 0))) { goto B226; }
namespace\__store24($l4 + 312, 0, $l10, $l14);
F2354::run(($l4 + 312) & 0xFFFFFFFF, $l10, $l10);
$l14 = (namespace\__loadI32($l4 + 312));
$l10 = (namespace\__loadI64($l4 + 320));
namespace\__store24($l0 + 2528, (namespace\__loadI64($l4 + 328)), $l10, $l14);
B226:
namespace\__storeI328((((($l14 + $l2) & 0xFFFFFFFF) + 132) & 0xFFFFFFFF), $l1);
goto B56;
B62:
if ((((namespace\__loadI64($l0 + 2544)) !== 0))) { goto B248; }
namespace\__store24($l4 + 312, 0, $l10, $l14);
F2354::run(($l4 + 312) & 0xFFFFFFFF, $l10, $l10);
$l14 = (namespace\__loadI32($l4 + 312));
$l10 = (namespace\__loadI64($l4 + 320));
namespace\__store24($l0 + 2528, (namespace\__loadI64($l4 + 328)), $l10, $l14);
B248:
namespace\__storeI328((((($l14 + $l2) & 0xFFFFFFFF) + 131) & 0xFFFFFFFF), $l1);
goto B56;
B61:
if ((((namespace\__loadI64($l0 + 2544)) !== 0))) { goto B270; }
namespace\__store24($l4 + 312, 0, $l10, $l14);
F2354::run(($l4 + 312) & 0xFFFFFFFF, $l10, $l10);
$l14 = (namespace\__loadI32($l4 + 312));
$l10 = (namespace\__loadI64($l4 + 320));
namespace\__store24($l0 + 2528, (namespace\__loadI64($l4 + 328)), $l10, $l14);
B270:
$l24 = ($l14 + $l2) & 0xFFFFFFFF;
namespace\__storeI328((($l24 + 130) & 0xFFFFFFFF), $l1 >> (16 & 31));
namespace\__storeI3216((($l24 + 128) & 0xFFFFFFFF), $l1);
goto B56;
B60:
namespace\__copy($__bloodpdfEngineM, $l9, ($l4 + 264) & 0xFFFFFFFF, 48);
goto B56;
B59:
if ((((namespace\__loadI64($l0 + 2544)) !== 0))) { goto B297; }
namespace\__store24($l4 + 312, 0, $l10, $l14);
F2354::run(($l4 + 312) & 0xFFFFFFFF, $l10, $l10);
$l14 = (namespace\__loadI32($l4 + 312));
$l10 = (namespace\__loadI64($l4 + 320));
namespace\__store24($l0 + 2528, (namespace\__loadI64($l4 + 328)), $l10, $l14);
B297:
namespace\__copy($__bloodpdfEngineM, ((($l14 + $l2) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF, ($l4 + 264) & 0xFFFFFFFF, 48);
goto B56;
B58:
namespace\__copy($__bloodpdfEngineM, $l8, ($l4 + 360) & 0xFFFFFFFF, 56);
goto B56;
B57:
if ((((namespace\__loadI64($l0 + 2544)) !== 0))) { goto B322; }
namespace\__store24($l4 + 312, 0, $l10, $l14);
F2354::run(($l4 + 312) & 0xFFFFFFFF, $l10, $l10);
$l14 = (namespace\__loadI32($l4 + 312));
$l10 = (namespace\__loadI64($l4 + 320));
namespace\__store24($l0 + 2528, (namespace\__loadI64($l4 + 328)), $l10, $l14);
B322:
namespace\__copy($__bloodpdfEngineM, ($l14 + $l2) & 0xFFFFFFFF, ($l4 + 360) & 0xFFFFFFFF, 56);
B56:
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
$l19 = (($l19 === $l7)) ? 0 : $l19;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l2 = ($l2 + 440) & 0xFFFFFFFF;
continue 1;
}
B30:
namespace\f346($l6, $l7, $l5);
$__bloodpdfEngineG0 = ($l4 + 416) & 0xFFFFFFFF;
}
}
