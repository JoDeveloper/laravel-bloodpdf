<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2388 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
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
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l12 = ($__bloodpdfEngineG0 - 1280) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = ($l6 + 1) & 0xFFFFFFFF;
if ((($l13 === 0))) { goto B53; }
$l14 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l14 === 0))) { goto B52; }
$l15 = (namespace\__loadI64($l5 + 16));
$t3 = namespace\__loadI64($l5 + 8);
$l6 = (int)(($l15 < -6917529027641081856));
$l16 = ($l6) ? (((($l15 >> 56) & 255)) & 31) : $t3;
$l17 = ($l16 & 0xFFFFFFFF);
$t4 = namespace\__loadI32($l5);
$l18 = ($l6) ? $l5 : $t4;
$l19 = ($l0 + 320) & 0xFFFFFFFF;
$l20 = ($l0 + 344) & 0xFFFFFFFF;
$l21 = ($l1 + 320) & 0xFFFFFFFF;
$l22 = ($l1 + 368) & 0xFFFFFFFF;
$l23 = ($l1 + 344) & 0xFFFFFFFF;
$l24 = ($l0 + 416) & 0xFFFFFFFF;
$l25 = ($l0 + 400) & 0xFFFFFFFF;
$l26 = ($l0 + 384) & 0xFFFFFFFF;
$l27 = ($l0 + 368) & 0xFFFFFFFF;
$l28 = ($l1 + 289) & 0xFFFFFFFF;
$l29 = ($l1 + 257) & 0xFFFFFFFF;
$l30 = ($l1 + 225) & 0xFFFFFFFF;
$l31 = ($l1 + 193) & 0xFFFFFFFF;
$l32 = ($l1 + 161) & 0xFFFFFFFF;
$l33 = ($l1 + 129) & 0xFFFFFFFF;
$l34 = ($l1 + 97) & 0xFFFFFFFF;
$l35 = ($l1 + 65) & 0xFFFFFFFF;
$l36 = ($l1 + 33) & 0xFFFFFFFF;
$l37 = ($l1 + 1) & 0xFFFFFFFF;
$l38 = (($l9 & 1) ? 4294967294 : 4294967295) & (($l8 & 1) ? 4294967287 : 4294967291);
$l39 = ((($l12 + 8) & 0xFFFFFFFF) + 296) & 0xFFFFFFFF;
$l40 = ((($l12 + 8) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF;
$l41 = ($l12 + 472) & 0xFFFFFFFF;
$l42 = ($l12 + 280) & 0xFFFFFFFF;
$l43 = ($l12 + 232) & 0xFFFFFFFF;
$l44 = ((($l12 + 728) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l45 = $l11 & 1;
$l46 = $l10 & 1;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l47 = $l10 & 255;
if ((($l47 > 7))) { goto B97; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l4))) { continue 2; }
$l5 = ($l15 & 0xFFFFFFFF);
$l48 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l15 = $l48;
$l8 = ($l3 + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l8 + 904)) !== 1))) { continue 1; }
$l15 = (namespace\__loadI64((($l8 + 776) & 0xFFFFFFFF)));
$t10 = namespace\__loadI64((($l8 + 768) & 0xFFFFFFFF));
$l5 = (int)(($l15 < -6917529027641081856));
$l49 = ($l5) ? (((($l15 >> 56) & 255)) & 31) : $t10;
$l6 = (int)(($l49 === 0));
if (($l6)) { goto B117; }
$l15 = $l48;
if ((($l16 === 0))) { continue 1; }
$l15 = $l48;
if ((($l49 !== $l16))) { continue 1; }
$l15 = $l48;
$l7 = ($l8 + 760) & 0xFFFFFFFF;
$t14 = namespace\__loadI32($l7);
if (((namespace\f21(($l5) ? $l7 : $t14, $l18, $l17)))) { continue 1; }
$l15 = (namespace\__loadI64((($l8 + 680) & 0xFFFFFFFF)));
$t18 = namespace\__loadI64((($l8 + 672) & 0xFFFFFFFF));
$l5 = (int)(($l15 < -6917529027641081856));
$l49 = ($l5) ? (((($l15 >> 56) & 255)) & 31) : $t18;
if ((($l49 === 0))) { goto B116; }
$l15 = $l48;
if ((($l49 !== $l16))) { continue 1; }
$l15 = $l48;
$t21 = namespace\__loadI32($l8 + 664);
if (((namespace\f21(($l5) ? (($l8 + 664) & 0xFFFFFFFF) : $t21, $l18, $l17)))) { continue 1; }
goto B116;
B117:
$l15 = $l48;
$l49 = (namespace\__loadI64($l8 + 680));
$t25 = namespace\__loadI64($l8 + 672);
$l5 = (int)(($l49 < -6917529027641081856));
if ((((($l5) ? (((($l49 >> 56) & 255)) & 31) : $t25) !== $l16))) { continue 1; }
if ((($l16 === 0))) { goto B116; }
$l15 = $l48;
$t28 = namespace\__loadI32($l8 + 664);
if (((namespace\f21(($l5) ? (($l8 + 664) & 0xFFFFFFFF) : $t28, $l18, $l17)))) { continue 1; }
B116:
$l5 = (namespace\__loadI328U($l8 + 912));
if (($l5)) { goto B170; }
$t33 = namespace\__loadI328U($l8 + 901);
$l5 = ((namespace\__shru64(8724414720, ((($t33 << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
B170:
$l15 = $l48;
if ((($l38 & $l5) & 255)) { continue 1; }
$l7 = (namespace\__loadI328U($l8 + 911));
if ((($l7 !== 1))) { goto B181; }
$l6 = ($l6) ? $l13 : $l14;
$l9 = (namespace\__loadI32($l8 + 892));
$l11 = (namespace\__loadI32($l8 + 888));
if (($l11)) { goto B189; }
$l15 = $l48;
if ((($l6 !== $l9))) { continue 1; }
goto B181;
B189:
$l15 = $l48;
$l49 = namespace\__sub64((($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6)), (($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9)));
$l50 = ($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11);
$t41 = $l49;
$l49 = namespace\__divs64($l49, $l50);
if ((($t41 !== ((\is_int($v64 = $l49 * $l50) ? $v64 : namespace\__mul64($l49, $l50)))))) { continue 1; }
$l15 = $l48;
if ((($l49 < 0))) { continue 1; }
B181:
$l15 = $l48;
if (((((((((((($l5 >> (1 & 31)) & 1) + ($l5 & 1)) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) | ((int)((($l5 & 12) !== 0)))) !== $l47))) { continue 1; }
if ((($l45 === 0))) { goto B215; }
$l6 = (namespace\__loadI328U($l8 + 784));
if ((($l6 !== 1))) { goto B218; }
namespace\__storeI328($l0 + 562, 1);
namespace\__storeF64($l0 + 464, (namespace\__loadF64($l8 + 792)));
B218:
if ((((namespace\__loadI328U($l8 + 800)) !== 1))) { goto B227; }
namespace\__storeI328($l0 + 562, 1);
namespace\__storeF64($l0 + 472, (namespace\__loadF64($l8 + 808)));
B227:
$l5 = (namespace\__loadI328U($l8 + 902));
if (($l6)) { goto B214; }
if (((($l5 & 255) !== 2))) { goto B214; }
goto B213;
B215:
$l5 = (namespace\__loadI328U($l8 + 902));
if ((($l5 !== 2))) { goto B214; }
if ((((namespace\__loadI328U($l8 + 784)) !== 1))) { goto B213; }
if ((((namespace\__loadI328U($l8 + 800)) !== 1))) { goto B213; }
$l51 = (namespace\__loadF64($l8 + 792));
$l52 = (namespace\__loadF64($l8 + 808));
if ((($l51 == $l52))) { goto B213; }
$l5 = (($l51 > $l52)) ? 1 : 2;
B214:
namespace\__storeI328($l2, $l5);
B213:
if ((((namespace\__loadI328U($l8 + 906)) !== 1))) { goto B264; }
namespace\__storeI328($l1, 0);
namespace\__storeI328($l0 + 558, 1);
goto B263;
B264:
if ((((namespace\__loadI328U($l8 + 320)) === 0))) { goto B263; }
namespace\__storeI64($l44 + 16, (namespace\__loadI64($l8 + 344)));
namespace\__storeI64($l44 + 8, (namespace\__loadI64($l8 + 336)));
namespace\__storeI64($l44, (namespace\__loadI64($l8 + 328)));
namespace\__storeI328($l1, 1);
namespace\__storeI64($l37, (namespace\__loadI64($l12 + 728)));
namespace\__storeI64($l37 + 8, (namespace\__loadI64($l12 + 736)));
namespace\__storeI64($l37 + 16, (namespace\__loadI64($l12 + 744)));
namespace\__storeI64($l37 + 23, (namespace\__loadI64($l12 + 751)));
namespace\__storeI328($l0 + 558, 0);
B263:
if ((((namespace\__loadI328U($l8 + 907)) !== 1))) { goto B293; }
namespace\__storeI328($l1 + 32, 0);
namespace\__storeI328($l0 + 559, 1);
goto B292;
B293:
if ((((namespace\__loadI328U($l8 + 352)) === 0))) { goto B292; }
namespace\__storeI64($l44 + 16, (namespace\__loadI64($l8 + 376)));
namespace\__storeI64($l44 + 8, (namespace\__loadI64($l8 + 368)));
namespace\__storeI64($l44, (namespace\__loadI64($l8 + 360)));
namespace\__storeI328($l1 + 32, 1);
namespace\__storeI64($l36, (namespace\__loadI64($l12 + 728)));
namespace\__storeI64($l36 + 8, (namespace\__loadI64($l12 + 736)));
namespace\__storeI64($l36 + 16, (namespace\__loadI64($l12 + 744)));
namespace\__storeI64($l36 + 23, (namespace\__loadI64($l12 + 751)));
namespace\__storeI328($l0 + 559, 0);
B292:
if ((((namespace\__loadI328U($l8 + 908)) !== 1))) { goto B322; }
namespace\__storeI328($l1 + 64, 0);
namespace\__storeI328($l0 + 560, 1);
goto B321;
B322:
if ((((namespace\__loadI328U($l8 + 384)) === 0))) { goto B321; }
namespace\__storeI64($l44 + 16, (namespace\__loadI64($l8 + 408)));
namespace\__storeI64($l44 + 8, (namespace\__loadI64($l8 + 400)));
namespace\__storeI64($l44, (namespace\__loadI64($l8 + 392)));
namespace\__storeI328($l1 + 64, 1);
namespace\__storeI64($l35, (namespace\__loadI64($l12 + 728)));
namespace\__storeI64($l35 + 8, (namespace\__loadI64($l12 + 736)));
namespace\__storeI64($l35 + 16, (namespace\__loadI64($l12 + 744)));
namespace\__storeI64($l35 + 23, (namespace\__loadI64($l12 + 751)));
namespace\__storeI328($l0 + 560, 0);
B321:
if ((((namespace\__loadI328U($l8 + 909)) !== 1))) { goto B351; }
namespace\__storeI328($l1 + 96, 0);
namespace\__storeI328($l0 + 561, 1);
goto B350;
B351:
if ((((namespace\__loadI328U($l8 + 416)) === 0))) { goto B350; }
namespace\__storeI64($l44 + 16, (namespace\__loadI64($l8 + 440)));
namespace\__storeI64($l44 + 8, (namespace\__loadI64($l8 + 432)));
namespace\__storeI64($l44, (namespace\__loadI64($l8 + 424)));
namespace\__storeI328($l1 + 96, 1);
namespace\__storeI64($l34, (namespace\__loadI64($l12 + 728)));
namespace\__storeI64($l34 + 8, (namespace\__loadI64($l12 + 736)));
namespace\__storeI64($l34 + 16, (namespace\__loadI64($l12 + 744)));
namespace\__storeI64($l34 + 23, (namespace\__loadI64($l12 + 751)));
namespace\__storeI328($l0 + 561, 0);
B350:
if ((((namespace\__loadI328U($l8 + 448)) === 0))) { goto B379; }
namespace\__storeI64($l44 + 16, (namespace\__loadI64($l8 + 472)));
namespace\__storeI64($l44 + 8, (namespace\__loadI64($l8 + 464)));
namespace\__storeI64($l44, (namespace\__loadI64($l8 + 456)));
namespace\__storeI328($l1 + 128, 1);
namespace\__storeI64($l33, (namespace\__loadI64($l12 + 728)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l12 + 736)));
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l12 + 744)));
namespace\__storeI64($l33 + 23, (namespace\__loadI64($l12 + 751)));
B379:
if ((((namespace\__loadI328U($l8 + 480)) === 0))) { goto B399; }
namespace\__storeI64($l44 + 16, (namespace\__loadI64($l8 + 504)));
namespace\__storeI64($l44 + 8, (namespace\__loadI64($l8 + 496)));
namespace\__storeI64($l44, (namespace\__loadI64($l8 + 488)));
namespace\__storeI328($l1 + 160, 1);
namespace\__storeI64($l32, (namespace\__loadI64($l12 + 728)));
namespace\__storeI64($l32 + 8, (namespace\__loadI64($l12 + 736)));
namespace\__storeI64($l32 + 16, (namespace\__loadI64($l12 + 744)));
namespace\__storeI64($l32 + 23, (namespace\__loadI64($l12 + 751)));
B399:
if ((((namespace\__loadI328U($l8 + 512)) === 0))) { goto B419; }
namespace\__storeI64($l44 + 16, (namespace\__loadI64($l8 + 536)));
namespace\__storeI64($l44 + 8, (namespace\__loadI64($l8 + 528)));
namespace\__storeI64($l44, (namespace\__loadI64($l8 + 520)));
namespace\__storeI328($l1 + 192, 1);
namespace\__storeI64($l31, (namespace\__loadI64($l12 + 728)));
namespace\__storeI64($l31 + 8, (namespace\__loadI64($l12 + 736)));
namespace\__storeI64($l31 + 16, (namespace\__loadI64($l12 + 744)));
namespace\__storeI64($l31 + 23, (namespace\__loadI64($l12 + 751)));
B419:
if ((((namespace\__loadI328U($l8 + 544)) === 0))) { goto B439; }
namespace\__storeI64($l44 + 16, (namespace\__loadI64($l8 + 568)));
namespace\__storeI64($l44 + 8, (namespace\__loadI64($l8 + 560)));
namespace\__storeI64($l44, (namespace\__loadI64($l8 + 552)));
namespace\__storeI328($l1 + 224, 1);
namespace\__storeI64($l30, (namespace\__loadI64($l12 + 728)));
namespace\__storeI64($l30 + 8, (namespace\__loadI64($l12 + 736)));
namespace\__storeI64($l30 + 16, (namespace\__loadI64($l12 + 744)));
namespace\__storeI64($l30 + 23, (namespace\__loadI64($l12 + 751)));
B439:
if ((((namespace\__loadI328U($l8 + 576)) === 0))) { goto B459; }
namespace\__storeI64($l44 + 16, (namespace\__loadI64($l8 + 600)));
namespace\__storeI64($l44 + 8, (namespace\__loadI64($l8 + 592)));
namespace\__storeI64($l44, (namespace\__loadI64($l8 + 584)));
namespace\__storeI328($l1 + 256, 1);
namespace\__storeI64($l29, (namespace\__loadI64($l12 + 728)));
namespace\__storeI64($l29 + 8, (namespace\__loadI64($l12 + 736)));
namespace\__storeI64($l29 + 16, (namespace\__loadI64($l12 + 744)));
namespace\__storeI64($l29 + 23, (namespace\__loadI64($l12 + 751)));
B459:
if ((((namespace\__loadI328U($l8 + 608)) === 0))) { goto B479; }
namespace\__storeI64($l44 + 16, (namespace\__loadI64($l8 + 632)));
namespace\__storeI64($l44 + 8, (namespace\__loadI64($l8 + 624)));
namespace\__storeI64($l44, (namespace\__loadI64($l8 + 616)));
namespace\__storeI328($l1 + 288, 1);
namespace\__storeI64($l28, (namespace\__loadI64($l12 + 728)));
namespace\__storeI64($l28 + 8, (namespace\__loadI64($l12 + 736)));
namespace\__storeI64($l28 + 16, (namespace\__loadI64($l12 + 744)));
namespace\__storeI64($l28 + 23, (namespace\__loadI64($l12 + 751)));
B479:
$l5 = (namespace\__loadI328U($l8 + 905));
if ((($l5 === 2))) { goto B499; }
namespace\__storeI328($l0 + 557, $l5);
B499:
if ((((namespace\__loadI328U($l8 + 896)) !== 1))) { goto B506; }
namespace\__storeI328($l0 + 552, 1);
namespace\__storeI32($l0 + 553, (namespace\__loadI32($l8 + 897)));
B506:
if ((((namespace\__loadI328U($l8 + 903)) !== 1))) { goto B514; }
namespace\__storeI64($l27 + 8, (namespace\__loadI64($l8 + 824)));
namespace\__storeI64($l27, (namespace\__loadI64($l8 + 816)));
namespace\__storeI64($l26, (namespace\__loadI64($l8 + 832)));
namespace\__storeI64($l26 + 8, (namespace\__loadI64($l8 + 840)));
namespace\__storeI64($l25, (namespace\__loadI64($l8 + 848)));
namespace\__storeI64($l25 + 8, (namespace\__loadI64($l8 + 856)));
namespace\__storeI64($l24, (namespace\__loadI64($l8 + 864)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l8 + 872)));
B514:
if ((((namespace\__loadI328U($l8 + 910)) !== 1))) { goto B535; }
namespace\__storeI328($l0 + 563, 1);
B535:
if ((((namespace\__loadI328U($l8)) === 0))) { goto B541; }
$l15 = (namespace\__loadI64($l8 + 232));
namespace\__storeI6432((namespace\f69($l23, 4, 3926114385)), $l15);
$l51 = (namespace\__loadF64($l8 + 880));
namespace\__storeF64((namespace\f69($l22, 8, 3926114385)), $l51);
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === 0))) { goto B541; }
$t186 = namespace\__loadI32($l8 + 224);
namespace\__copy($__bloodpdfEngineM, ($l12 + 672) & 0xFFFFFFFF, ($t186 + $l5) & 0xFFFFFFFF, 56);
F1026::run(($l12 + 672) & 0xFFFFFFFF);
$t187 = namespace\f69($l21, 56, 3926114385);
namespace\__copy($__bloodpdfEngineM, $t187, ($l12 + 672) & 0xFFFFFFFF, 56);
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
$l5 = ($l5 + 56) & 0xFFFFFFFF;
continue 1;
}
B541:
if ((($l46 === 0))) { goto B568; }
namespace\__storeF64($l0 + 512, (namespace\__loadF64($l8 + 880)));
$l15 = (namespace\__loadI64($l8 + 696));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === 0))) { goto B576; }
$t192 = namespace\__loadI32($l8 + 688);
namespace\__copy($__bloodpdfEngineM, ($l12 + 616) & 0xFFFFFFFF, ($t192 + $l5) & 0xFFFFFFFF, 56);
F1026::run(($l12 + 616) & 0xFFFFFFFF);
$t193 = namespace\f69($l20, 56, 3926114385);
namespace\__copy($__bloodpdfEngineM, $t193, ($l12 + 616) & 0xFFFFFFFF, 56);
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
$l5 = ($l5 + 56) & 0xFFFFFFFF;
continue 1;
}
B576:
$l53 = (namespace\__loadI64($l8 + 648));
$l54 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l54 === $l53))) { goto B568; }
$t196 = namespace\__loadI32($l8 + 640);
namespace\__copy($__bloodpdfEngineM, ($l12 + 8) & 0xFFFFFFFF, ($t196 + (namespace\__mul32((($l54 & 0xFFFFFFFF)), 608))) & 0xFFFFFFFF, 608);
$l54 = (\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1));
F2392::run(($l12 + 8) & 0xFFFFFFFF);
$l11 = (namespace\__loadI32($l0 + 320));
$l6 = ($l11 + 594) & 0xFFFFFFFF;
$l49 = (namespace\__loadI64($l0 + 328));
$l50 = 0;
$l5 = 4294967295;
$l9 = (namespace\__loadI328U($l12 + 602)) & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = $l50;
if ((($l49 === $l15))) { goto B611; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l50 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l7 = (namespace\__loadI328U($l6));
$l6 = ($l6 + 608) & 0xFFFFFFFF;
if ((($l7 !== $l9))) { continue 1; }
break;
}
$t203 = namespace\__loadI32($l12 + 232);
$t204 = namespace\__loadI64($l12 + 240);
$t205 = namespace\__loadI64($l12 + 248);
F911::run($t203, $t204, $t205);
namespace\__zero24($l43);
if ((((namespace\__loadI64($l12 + 296)) < 1))) { goto B633; }
namespace\f64($l42);
B633:
namespace\__zero24($l42);
$t208 = namespace\__loadI32($l12 + 472);
$t209 = namespace\__loadI64($l12 + 480);
$t210 = namespace\__loadI64($l12 + 488);
namespace\f315($t208, $t209, $t210);
namespace\__zero24($l41);
$l55 = (namespace\__loadI64($l12 + 264));
$l7 = (namespace\__loadI32($l12 + 256));
namespace\__storeI64($l40 + 8, 0);
$l56 = (namespace\__loadI64($l12 + 272));
namespace\__storeI64($l40 + 16, 0);
namespace\__storeI64($l40, 0);
$l57 = (namespace\__loadI64($l0 + 336));
$l50 = $l55;
$l6 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === 0))) { goto B662; }
namespace\__copy($__bloodpdfEngineM, ($l12 + 1200) & 0xFFFFFFFF, $l6, 56);
if ((($l56 !== 0))) { goto B668; }
F1026::run(($l12 + 1200) & 0xFFFFFFFF);
B668:
if ((!(($l15 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B51; }
if ((($l57 !== 0))) { goto B675; }
namespace\__store24($l12 + 1256, 0, $l49, $l11);
F333::run(($l12 + 1256) & 0xFFFFFFFF, $l49, $l49, 1082845905);
$l11 = (namespace\__loadI32($l12 + 1256));
$l49 = (namespace\__loadI64($l12 + 1264));
$l57 = (namespace\__loadI64($l12 + 1272));
namespace\__store24($l0 + 320, $l57, $l49, $l11);
B675:
$t222 = namespace\f69(((($l11 + ((($l5 * 608) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF, 56, 2263002861);
namespace\__copy($__bloodpdfEngineM, $t222, ($l12 + 1200) & 0xFFFFFFFF, 56);
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : namespace\__add64($l50, -1));
$l6 = ($l6 + 56) & 0xFFFFFFFF;
continue 1;
}
B662:
$l50 = (namespace\__loadI64(0 + 1299352));
$l58 = $l50 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l58 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l58 + 1) ? $v64 : namespace\__add64($l58, 1)))) | ($l50 & -4294967296));
F244::run($l7, ($l7) ? ((($l56 === 0)) ? $l55 : 0) : $l55, $l56);
namespace\__storeI6432(0 + 1299352, $l50);
$l9 = (namespace\__loadI32($l12 + 304));
namespace\__storeI64($l39, 0);
$l55 = (namespace\__loadI64($l12 + 312));
namespace\__storeI64($l39 + 8, 0);
$l56 = (namespace\__loadI64($l12 + 320));
namespace\__storeI64($l39 + 16, 0);
$l7 = (namespace\__loadI32($l19));
$l50 = $l55;
$l6 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === 0))) { goto B720; }
namespace\__copy($__bloodpdfEngineM, ($l12 + 728) & 0xFFFFFFFF, $l6, 472);
if ((($l56 !== 0))) { goto B726; }
F2393::run(($l12 + 728) & 0xFFFFFFFF);
B726:
if ((!(($l15 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B50; }
if ((($l57 !== 0))) { goto B733; }
namespace\__store24($l12 + 1256, 0, $l49, $l7);
F333::run(($l12 + 1256) & 0xFFFFFFFF, $l49, $l49, 1082845905);
$l7 = (namespace\__loadI32($l12 + 1256));
$l49 = (namespace\__loadI64($l12 + 1264));
$l57 = (namespace\__loadI64($l12 + 1272));
namespace\__store24($l0 + 320, $l57, $l49, $l7);
B733:
$t235 = namespace\f69(((($l7 + ((($l5 * 608) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 296) & 0xFFFFFFFF, 472, 2263002861);
namespace\__copy($__bloodpdfEngineM, $t235, ($l12 + 728) & 0xFFFFFFFF, 472);
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : namespace\__add64($l50, -1));
$l6 = ($l6 + 472) & 0xFFFFFFFF;
continue 1;
}
B720:
$l15 = (namespace\__loadI64(0 + 1299352));
$l49 = $l15 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l49 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l49 + 1) ? $v64 : namespace\__add64($l49, 1)))) | ($l15 & -4294967296));
F339::run($l9, ($l9) ? ((($l56 === 0)) ? $l55 : 0) : $l55, $l56);
namespace\__storeI6432(0 + 1299352, $l15);
continue 1;
B611:
$t237 = F247::run($l19, 608, 1082845905);
namespace\__copy($__bloodpdfEngineM, $t237, ($l12 + 8) & 0xFFFFFFFF, 608);
continue 1;
}
B568:
$l15 = $l48;
continue 1;
}
break;
}
B97:
$__bloodpdfEngineG0 = ($l12 + 1280) & 0xFFFFFFFF;
return;
B53:
namespace\f45(501640547, 18);
namespace\__trap();
B52:
namespace\f45(501640547, 23);
namespace\__trap();
B51:
namespace\f48(541422952, 21);
namespace\__trap();
B50:
namespace\f48(541422952, 30);
namespace\__trap();
}
}
