<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2397 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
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
$l11 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = (namespace\__loadI64($l2 + 8));
if ((($l12 === 0))) { goto B18; }
$l13 = (namespace\__loadI64($l9 + 8));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B18; }
if ((((32767 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B18; }
$l14 = (namespace\__loadI64($l8));
if ((((262143 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B18; }
$l15 = ((($l11 + 8) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$l16 = ((($l11 + 8) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l17 = ((($l11 + 8) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l18 = ((($l11 + 112) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$l19 = ((($l11 + 112) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l20 = ((($l11 + 272) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
namespace\__zero24($l11 + 344);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B42; }
$l21 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l11 + 288, $l21);
namespace\__storeI64($l11 + 280, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l11 + 272, (namespace\__loadI64($l5)));
if ((($l21 > 0))) { goto B55; }
if ((($l21 !== -5764607523034234880))) { goto B54; }
B55:
namespace\f115(($l11 + 272) & 0xFFFFFFFF);
B54:
namespace\__storeI64($l20 + 16, (namespace\__loadI64((($l5 + 40) & 0xFFFFFFFF))));
namespace\__storeI64($l20 + 8, (namespace\__loadI64((($l5 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l20, (namespace\__loadI64((($l5 + 24) & 0xFFFFFFFF))));
$l21 = (namespace\__loadI64($l11 + 312));
if ((($l21 > 0))) { goto B70; }
if ((($l21 !== -5764607523034234880))) { goto B69; }
B70:
namespace\f115($l20);
B69:
$t19 = namespace\f69(($l11 + 344) & 0xFFFFFFFF, 48, 2197549717);
namespace\__copy($__bloodpdfEngineM, $t19, ($l11 + 272) & 0xFFFFFFFF, 48);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l5 = ($l5 + 48) & 0xFFFFFFFF;
continue 1;
}
B42:
$l22 = ($l0 + 16) & 0xFFFFFFFF;
$l23 = (namespace\__loadI32($l10));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l0 = (((int)(((32767 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) | ((int)(((262143 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))))) | ((int)(!(($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))));
$l20 = ($l22 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l20;
if ((($l1 === $l6))) { goto B95; }
if ((($l0 === 0))) { goto B101; }
$t23 = namespace\__loadI32($l11 + 344);
$t24 = namespace\__loadI64($l11 + 352);
$t25 = namespace\__loadI64($l11 + 360);
F482::run($t23, $t24, $t25);
goto B18;
B101:
$l20 = ($l5 + 24) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l21 = (namespace\__loadI64($l5));
$t27 = namespace\__loadI64((($l5 + 4294967288) & 0xFFFFFFFF));
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t27) === 0))) { continue 1; }
break;
}
$l5 = ($l5 + 4294967280) & 0xFFFFFFFF;
if ((!namespace\__ltu64(((\is_int($v64 = 262144 - $l14) ? $v64 : namespace\__sub64(262144, $l14))), $l12))) { goto B120; }
if ((($l13 === 0))) { goto B123; }
$t31 = namespace\__loadI32($l11 + 344);
$t32 = namespace\__loadI64($l11 + 352);
$t33 = namespace\__loadI64($l11 + 360);
F482::run($t31, $t32, $t33);
goto B18;
B123:
namespace\__zero24($l11 + 320);
$l20 = (namespace\__loadI32($l2));
$l6 = 262144;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l6))) { goto B138; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 216) & 0xFFFFFFFF, $l20, 56);
F1026::run(($l11 + 216) & 0xFFFFFFFF);
$t36 = namespace\f69(($l11 + 320) & 0xFFFFFFFF, 56, 2197549717);
namespace\__copy($__bloodpdfEngineM, $t36, ($l11 + 216) & 0xFFFFFFFF, 56);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l20 = ($l20 + 56) & 0xFFFFFFFF;
continue 1;
}
B138:
$l6 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l11 + 128, $l6);
namespace\__storeI64($l11 + 120, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l11 + 112, (namespace\__loadI64($l5)));
if ((($l6 > 0))) { goto B160; }
if ((($l6 !== -5764607523034234880))) { goto B159; }
B160:
namespace\f115(($l11 + 112) & 0xFFFFFFFF);
B159:
namespace\__storeI64($l19 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l19 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l19, (namespace\__loadI64($l4)));
$l6 = (namespace\__loadI64($l11 + 176));
if ((($l6 > 0))) { goto B175; }
if ((($l6 !== -5764607523034234880))) { goto B174; }
B175:
namespace\f115($l19);
B174:
namespace\__storeI64($l18 + 16, (namespace\__loadI64($l11 + 360)));
namespace\__storeI64($l18 + 8, (namespace\__loadI64($l11 + 352)));
namespace\__storeI64($l18, (namespace\__loadI64($l11 + 344)));
F2361::run($l18);
$t51 = namespace\__loadI32($l11 + 344);
$t52 = namespace\__loadI64($l11 + 352);
$t53 = namespace\__loadI64($l11 + 360);
F482::run($t51, $t52, $t53);
namespace\__storeI32($l11 + 212, $l3);
namespace\__storeI64($l11 + 152, (namespace\__loadI64($l11 + 336)));
namespace\__storeI64($l11 + 144, (namespace\__loadI64($l11 + 328)));
namespace\__storeI64($l11 + 136, (namespace\__loadI64($l11 + 320)));
namespace\__storeI32($l11 + 208, $l23);
$t57 = namespace\f69($l9, 104, 2197549717);
namespace\__copy($__bloodpdfEngineM, $t57, ($l11 + 112) & 0xFFFFFFFF, 104);
$l5 = ($l23 + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B17; }
namespace\__storeI64($l8, 262144);
namespace\__storeI32($l10, $l5);
goto B18;
B120:
$l21 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l11 + 24, $l21);
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l5)));
if ((($l21 > 0))) { goto B221; }
if ((($l21 !== -5764607523034234880))) { goto B220; }
B221:
namespace\f115(($l11 + 8) & 0xFFFFFFFF);
B220:
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l17, (namespace\__loadI64($l2)));
F2366::run($l17);
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l16, (namespace\__loadI64($l4)));
$l21 = (namespace\__loadI64($l11 + 72));
if ((($l21 > 0))) { goto B243; }
if ((($l21 !== -5764607523034234880))) { goto B242; }
B243:
namespace\f115($l16);
B242:
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l11 + 360)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l11 + 352)));
namespace\__storeI64($l15, (namespace\__loadI64($l11 + 344)));
F2361::run($l15);
namespace\__storeI32($l11 + 108, $l3);
namespace\__storeI32($l11 + 104, $l23);
$t76 = namespace\f69($l9, 104, 2197549717);
namespace\__copy($__bloodpdfEngineM, $t76, ($l11 + 8) & 0xFFFFFFFF, 104);
$l23 = ($l23 + 1) & 0xFFFFFFFF;
if ((($l23 === 0))) { goto B16; }
namespace\__storeI32($l10, $l23);
$l14 = (\is_int($v64 = $l14 + $l12) ? $v64 : namespace\__add64($l14, $l12));
namespace\__storeI64($l8, $l14);
$l13 = (namespace\__loadI64($l9 + 8));
continue 1;
B95:
break;
}
$t79 = namespace\__loadI32($l11 + 344);
$t80 = namespace\__loadI64($l11 + 352);
$t81 = namespace\__loadI64($l11 + 360);
F482::run($t79, $t80, $t81);
B18:
$__bloodpdfEngineG0 = ($l11 + 368) & 0xFFFFFFFF;
return;
B17:
namespace\f45(1098774858, 115);
namespace\__trap();
B16:
namespace\f45(1098774858, 139);
namespace\__trap();
}
}
