<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F913 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l6 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 1.0;
if ((($l5 < (1.0)))) { goto B18; }
if ((($l5 != $l5))) { goto B18; }
$l7 = $l5;
if ((($l5 != (1.0)))) { goto B18; }
$l7 = 1.0;
B18:
$l8 = ($l6 + 144) & 0xFFFFFFFF;
namespace\f78(($l6 + 48) & 0xFFFFFFFF, 0, 0, 0, 40, $l2, 0, 1571345671);
namespace\__storeI64($l6 + 384, 0);
namespace\__storeI32($l6 + 380, 0);
namespace\__storeI64($l6 + 392, (namespace\__loadI64($l6 + 64)));
namespace\__storeI6432($l6 + 376, (namespace\__loadI64($l6 + 48)));
$l9 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B37; }
$t6 = namespace\f74(($l6 + 376) & 0xFFFFFFFF, 40, 1571345671);
namespace\__copy($__bloodpdfEngineM, $t6, $l1, 40);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l1 = ($l1 + 40) & 0xFFFFFFFF;
continue 1;
}
B37:
if (((($l2 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B50; }
F914::run(($l6 + 376) & 0xFFFFFFFF, $l4);
$l10 = (namespace\__loadI64($l6 + 384));
if ((((1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B54; }
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l6 + 392)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l6 + 384)));
namespace\__storeI64($l0, (namespace\__loadI64($l6 + 376)));
goto B49;
B54:
namespace\__zero24($l6 + 352);
if (((($l3 & 1) === 0))) { goto B79; }
$l11 = (namespace\__loadI32($l6 + 376));
$l1 = ($l11 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t15 = namespace\__loadF64((($l1 + 4294967256) & 0xFFFFFFFF));
$l5 = (namespace\__loadF64($l11));
$l12 = $t15 - $l5;
if (((((int)(($l12 <= (0.0005)))) === 0))) { goto B78; }
$l3 = (namespace\__loadI32((($l1 + 4294967288) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l6 + 392)) === 0))) { goto B93; }
namespace\f85($l11);
B93:
namespace\f75(($l6 + 32) & 0xFFFFFFFF, 0, 1, 0, 40, 1571345671);
$l9 = (namespace\__loadI64($l6 + 40));
$l1 = (namespace\__loadI32($l6 + 32));
namespace\__zero24($l1 + 8);
namespace\__storeI64($l1, 0);
namespace\__storeI328($l1 + 38, 0);
namespace\__storeI3216($l1 + 36, 0);
namespace\__storeI32($l1 + 32, $l3);
namespace\__store24($l0, $l9, 2, $l1);
namespace\__storeI64((($l1 + 48) & 0xFFFFFFFF), 0);
namespace\__storeI64((($l1 + 40) & 0xFFFFFFFF), 4607182418800017408);
namespace\__storeI64((($l1 + 56) & 0xFFFFFFFF), 0);
namespace\__storeI64((($l1 + 64) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l1 + 76) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l1 + 72) & 0xFFFFFFFF), $l3);
goto B49;
B79:
$l11 = (namespace\__loadI32($l6 + 376));
if ((($l7 > (1.0001)))) { goto B77; }
goto B71;
B78:
$l2 = (F915::run(namespace\__fdiv(((0.0) - $l5), $l12)));
$l9 = (F915::run(namespace\__fdiv(($l7 - $l5), $l12)));
$l13 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
if ((($l13 < $l9))) { goto B75; }
$l9 = (\is_int($v64 = $l13 - $l2) ? $v64 : namespace\__sub64($l13, $l2));
if (((((int)(($l13 < $l2))) !== ((int)(($l9 < 0)))))) { goto B74; }
if ((($l9 < 65))) { goto B139; }
$l13 = (\is_int($v64 = $l2 + 64) ? $v64 : namespace\__add64($l2, 64));
if ((($l13 < $l2))) { goto B73; }
B139:
$l5 = namespace\__fdiv($l12, $l7);
$l14 = $l5 + (1.0);
$l15 = -$l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 > $l13))) { goto B76; }
$l4 = $l12 * ((float)$l2);
$l9 = $l10;
$l1 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B156; }
$t33 = namespace\__loadF64($l1);
$l5 = namespace\__fdiv(($l4 + $t33), $l7);
if (((((int)(($l5 >= $l15))) === 0))) { goto B161; }
if (((((int)(($l5 <= $l14))) === 0))) { goto B161; }
$l16 = (namespace\__loadI32((($l1 + 32) & 0xFFFFFFFF)));
$l3 = (namespace\f74(($l6 + 352) & 0xFFFFFFFF, 40, 1571345671));
namespace\__storeI64($l3 + 8, 0);
namespace\__storeF64($l3, $l5);
namespace\__storeI64($l3 + 16, 0);
namespace\__storeI64($l3 + 24, 0);
namespace\__storeI328($l3 + 38, 0);
namespace\__storeI3216($l3 + 36, 0);
namespace\__storeI32($l3 + 32, $l16);
B161:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l1 = ($l1 + 40) & 0xFFFFFFFF;
continue 1;
}
B156:
$l9 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((($l9 < $l2))) { goto B72; }
$l2 = $l9;
continue 1;
}
B77:
$l9 = $l10;
$l1 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B71; }
namespace\__storeF64($l1, namespace\__fdiv((namespace\__loadF64($l1)), $l7));
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l1 = ($l1 + 40) & 0xFFFFFFFF;
continue 1;
}
B76:
$l2 = (namespace\__loadI64($l6 + 360));
if (((($l2 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B71; }
$l17 = (namespace\__loadI32($l6 + 352));
goto B70;
B75:
namespace\f45(785672835, 90);
namespace\__trap();
B74:
namespace\f45(785672835, 103);
namespace\__trap();
B73:
namespace\f45(785672835, 107);
namespace\__trap();
B72:
namespace\f45(785672835, 162);
namespace\__trap();
B71:
$l17 = $l11;
$l2 = $l10;
B70:
$l10 = 0;
namespace\__zero24($l6 + 328);
if ((((namespace\__loadF64($l17)) > (0.0)))) { goto B234; }
$l1 = ($l17 + 4294967288) & 0xFFFFFFFF;
$l3 = 0;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = $l9;
$l18 = $l3;
$l9 = $l10;
if ((($l2 === $l9))) { goto B241; }
$l10 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l16 = ($l1 + 8) & 0xFFFFFFFF;
$l3 = 1;
$l19 = ($l1 + 40) & 0xFFFFFFFF;
$l1 = $l19;
$l5 = (namespace\__loadF64($l16));
if ((($l5 <= (1.0E-9)))) { continue 1; }
break;
}
$l1 = ($l13 & 0xFFFFFFFF);
if (((($l18 & 1) === 0))) { goto B261; }
$l3 = ($l17 + ((($l1 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = (namespace\__loadF64($l3));
if (((((int)(($l7 < (-1.0E-9)))) === 0))) { goto B261; }
$l5 = $l5 - $l7;
if (((((int)(($l5 > (1.0E-9)))) === 0))) { goto B261; }
F884::run(($l6 + 324) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF, $l19, namespace\__fdiv(((0.0) - $l7), $l5));
$l3 = (namespace\__loadI32($l6 + 324));
goto B232;
B261:
$l3 = (namespace\__loadI32((((($l17 + ((($l1 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF)));
goto B233;
B241:
$l3 = (namespace\__loadI32((((($l17 + (namespace\__mul32((($l2 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF)));
goto B233;
B234:
$l3 = (namespace\__loadI32($l17 + 32));
B233:
namespace\__storeI32($l6 + 324, $l3);
B232:
$l1 = (namespace\f74(($l6 + 328) & 0xFFFFFFFF, 40, 1571345671));
namespace\__zero24($l1 + 8);
namespace\__storeI64($l1, 0);
namespace\__storeI32($l1 + 36, 0);
namespace\__storeI32($l1 + 32, $l3);
$l9 = $l2;
$l1 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B300; }
$l5 = (namespace\__loadF64($l1));
if (((((int)(($l5 > (0.0001)))) === 0))) { goto B305; }
if (((((int)(($l5 < (0.9999)))) === 0))) { goto B305; }
$l16 = (namespace\__loadI32((($l1 + 32) & 0xFFFFFFFF)));
$l3 = (namespace\f74(($l6 + 328) & 0xFFFFFFFF, 40, 1571345671));
namespace\__storeI64($l3 + 8, 0);
namespace\__storeF64($l3, $l5);
namespace\__storeI64($l3 + 16, 0);
namespace\__storeI64($l3 + 24, 0);
namespace\__storeI328($l3 + 38, 0);
namespace\__storeI3216($l3 + 36, 0);
namespace\__storeI32($l3 + 32, $l16);
B305:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l1 = ($l1 + 40) & 0xFFFFFFFF;
continue 1;
}
B300:
if ((((namespace\__loadF64($l17)) >= (1.0)))) { goto B330; }
$l1 = $l17;
$l9 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = $l9;
if ((($l2 === $l10))) { goto B336; }
$l9 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l1 = ($l1 + 40) & 0xFFFFFFFF;
$l5 = (namespace\__loadF64($l1));
if (((((int)(($l5 >= (0.999999999)))) === 0))) { continue 1; }
break;
}
$l3 = ($l17 + (namespace\__mul32(((((\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1))) & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l7 = (namespace\__loadF64($l3));
if (((((int)(($l7 >= (0.999999999)))) === 0))) { goto B350; }
namespace\__storeI32($l6 + 320, (namespace\__loadI32($l3 + 32)));
goto B329;
B350:
$l5 = $l5 - $l7;
if (((((int)(($l5 <= (1.0E-9)))) === 0))) { goto B360; }
namespace\__storeI32($l6 + 320, (namespace\__loadI32($l3 + 32)));
goto B329;
B360:
F884::run(($l6 + 320) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF, ($l1 + 32) & 0xFFFFFFFF, namespace\__fdiv(((1.0) - $l7), $l5));
goto B329;
B336:
namespace\__storeI32($l6 + 320, (namespace\__loadI32((((($l17 + (namespace\__mul32((($l2 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF))));
goto B329;
B330:
namespace\__storeI32($l6 + 320, (namespace\__loadI32($l17 + 32)));
B329:
if ((((namespace\__loadI64($l6 + 368)) === 0))) { goto B378; }
namespace\f85((namespace\__loadI6432U($l6 + 352)));
B378:
if ((((namespace\__loadI64($l6 + 392)) === 0))) { goto B385; }
namespace\f85($l11);
B385:
$l3 = (namespace\__loadI32($l6 + 320));
$l1 = (namespace\f74(($l6 + 328) & 0xFFFFFFFF, 40, 1571345671));
namespace\__storeI64($l1 + 8, 0);
namespace\__storeI64($l1, 4607182418800017408);
namespace\__storeI64($l1 + 16, 0);
namespace\__storeI64($l1 + 24, 0);
namespace\__storeI32($l1 + 36, 0);
namespace\__storeI32($l1 + 32, $l3);
$l10 = (namespace\__loadI64($l6 + 336));
if ((($l10 === 0))) { goto B401; }
namespace\f78(($l6 + 8) & 0xFFFFFFFF, 0, 0, 0, 40, $l10, 0, 1571345671);
namespace\__storeI64($l6 + 304, 0);
namespace\__storeI32($l6 + 300, 0);
namespace\__storeI64($l6 + 312, (namespace\__loadI64($l6 + 24)));
namespace\__storeI6432($l6 + 296, (namespace\__loadI64($l6 + 8)));
$l19 = (namespace\__loadI32($l6 + 328));
namespace\__copy($__bloodpdfEngineM, ($l6 + 152) & 0xFFFFFFFF, $l19, 40);
$t88 = namespace\f74(($l6 + 296) & 0xFFFFFFFF, 40, 1571345671);
namespace\__copy($__bloodpdfEngineM, $t88, ($l6 + 152) & 0xFFFFFFFF, 40);
$l1 = ($l6 + 120) & 0xFFFFFFFF;
$l3 = ((($l6 + 216) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l16 = ((($l6 + 256) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l2 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l10))) { goto B427; }
$l11 = ($l19 + (namespace\__mul32((($l2 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l6 + 256) & 0xFFFFFFFF, ($l11 + 4294967256) & 0xFFFFFFFF, 40);
namespace\__copy($__bloodpdfEngineM, ($l6 + 216) & 0xFFFFFFFF, $l11, 40);
$t90 = namespace\__loadF64($l6 + 216);
$l7 = (namespace\__loadF64($l6 + 256));
$l4 = $t90 - $l7;
if (((((int)(($l4 > (0.002)))) === 0))) { goto B426; }
$l11 = (namespace\__loadI328U($l6 + 291)) & 255;
if ((($l11 === 0))) { goto B426; }
$l18 = (namespace\__loadI328U($l6 + 251)) & 255;
if ((($l18 === 0))) { goto B426; }
if ((($l11 === $l18))) { goto B426; }
$t98 = namespace\__loadI328U($l6 + 288);
$t99 = namespace\__loadI328U($l6 + 248);
if ((($t98 !== $t99))) { goto B449; }
$t101 = namespace\__loadI328U($l6 + 289);
$t102 = namespace\__loadI328U($l6 + 249);
if ((($t101 !== $t102))) { goto B449; }
$t104 = namespace\__loadI328U($l6 + 290);
$t105 = namespace\__loadI328U($l6 + 250);
if ((($t104 === $t105))) { goto B426; }
B449:
$l9 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 12))) { goto B426; }
$l5 = namespace\__fdiv((namespace\__u64tof($l9)), (12.0));
F884::run($l8, $l16, $l3, $l5);
namespace\__storeI64($l1, 0);
namespace\__storeI64($l1 + 8, 0);
namespace\__storeI64($l1 + 16, 0);
namespace\__storeI328($l6 + 150, 0);
namespace\__storeI3216($l6 + 148, 0);
namespace\__storeF64($l6 + 112, $l7 + ($l4 * $l5));
$t108 = namespace\f74(($l6 + 296) & 0xFFFFFFFF, 40, 1571345671);
namespace\__copy($__bloodpdfEngineM, $t108, ($l6 + 112) & 0xFFFFFFFF, 40);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B427:
if ((((namespace\__loadI64($l6 + 344)) === 0))) { goto B482; }
namespace\f85($l19);
B482:
namespace\__zero24($l6 + 192);
$l9 = (namespace\__loadI64($l6 + 304));
if ((($l9 === 0))) { goto B423; }
$l11 = (namespace\__loadI32($l6 + 296));
namespace\__copy($__bloodpdfEngineM, ($l6 + 72) & 0xFFFFFFFF, $l11, 40);
$t114 = namespace\f74(($l6 + 192) & 0xFFFFFFFF, 40, 1571345671);
namespace\__copy($__bloodpdfEngineM, $t114, ($l6 + 72) & 0xFFFFFFFF, 40);
$l3 = ($l11 + 40) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B507; }
$l2 = (namespace\__loadI64($l6 + 200));
$l10 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
if (((($l2 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B422; }
$l16 = (namespace\__loadI32((($l3 + 32) & 0xFFFFFFFF)));
$l1 = (namespace\__loadI32($l6 + 192));
$l7 = (namespace\__loadF64((($l1 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF)));
if ((($l9 !== 1))) { goto B506; }
$l5 = 1.0;
if (((((int)(($l7 >= (0.9999)))) === 0))) { goto B505; }
if ((!((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B505; }
$l1 = ($l1 + (namespace\__mul32((($l2 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l8 = ($l1 + 4294967264) & 0xFFFFFFFF;
namespace\__storeI64($l8, 0);
namespace\__storeI64((($l1 + 4294967256) & 0xFFFFFFFF), 4607180617360166460);
namespace\__storeI64($l8 + 8, 0);
namespace\__storeI64($l8 + 16, 0);
namespace\__storeI328((($l1 + 4294967294) & 0xFFFFFFFF), 0);
namespace\__storeI3216((($l1 + 4294967292) & 0xFFFFFFFF), 0);
goto B505;
B507:
if ((((namespace\__loadI64($l6 + 312)) === 0))) { goto B538; }
namespace\f85($l11);
B538:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l6 + 208)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l6 + 200)));
namespace\__storeI64($l0, (namespace\__loadI64($l6 + 192)));
goto B49;
B506:
$l5 = (namespace\__loadF64($l3));
if (((((int)(($l5 <= ($l7 + (0.0001))))) === 0))) { goto B552; }
$l5 = $l7 + (0.0002);
if ((($l5 < (0.9997)))) { goto B552; }
$l5 = 0.9997;
B552:
if (((((int)(($l5 > $l7))) === 0))) { goto B504; }
if (((((int)(($l5 < (0.9998)))) === 0))) { goto B504; }
B505:
$l1 = (namespace\f74(($l6 + 192) & 0xFFFFFFFF, 40, 1571345671));
namespace\__storeI64($l1 + 8, 0);
namespace\__storeF64($l1, $l5);
namespace\__storeI64($l1 + 16, 0);
namespace\__storeI64($l1 + 24, 0);
namespace\__storeI328($l1 + 38, 0);
namespace\__storeI3216($l1 + 36, 0);
namespace\__storeI32($l1 + 32, $l16);
B504:
$l3 = ($l3 + 40) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
continue 1;
}
B426:
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$t135 = namespace\f74(($l6 + 296) & 0xFFFFFFFF, 40, 1571345671);
namespace\__copy($__bloodpdfEngineM, $t135, ($l6 + 216) & 0xFFFFFFFF, 40);
continue 1;
}
B423:
namespace\f48(785672835, 359);
namespace\__trap();
B422:
namespace\f45(785672835, 375);
namespace\__trap();
B401:
namespace\__zero24($l6 + 296);
namespace\f48(785672835, 252);
namespace\__trap();
B50:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l6 + 392)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l6 + 384)));
namespace\__storeI64($l0, (namespace\__loadI64($l6 + 376)));
B49:
$__bloodpdfEngineG0 = ($l6 + 400) & 0xFFFFFFFF;
}
}
