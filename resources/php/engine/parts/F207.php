<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F207 {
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
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0;
$l4 = ($__bloodpdfEngineG0 - 4304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f175(($l4 + 3072) & 0xFFFFFFFF, $l1, 1230024);
namespace\f175(($l4 + 3016) & 0xFFFFFFFF, $l1, 1248152);
$l5 = (namespace\__loadI328U($l4 + 3016));
$l6 = (namespace\__loadI328U($l4 + 3072));
if ((($l6 !== 5))) { goto B47; }
if (((($l5 & 255) !== 4))) { goto B47; }
if ((((F177::run(($l4 + 3016) & 0xFFFFFFFF)) === 0))) { goto B46; }
F186::run(($l4 + 2960) & 0xFFFFFFFF, ($l4 + 3016) & 0xFFFFFFFF, 0);
namespace\f175(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1248416);
namespace\__zero24($l4 + 4136);
$l5 = (namespace\__loadI328U($l4 + 4248));
if ((($l5 !== 4))) { goto B64; }
$l7 = (F177::run(($l4 + 4248) & 0xFFFFFFFF));
if ((($l7 === 0))) { goto B63; }
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 !== $l8))) { goto B76; }
$l5 = ($l4 + 4248) & 0xFFFFFFFF;
goto B44;
B76:
F186::run(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, $l8);
namespace\f182(($l4 + 896) & 0xFFFFFFFF, ($l4 + 4192) & 0xFFFFFFFF, 1098293, 0, 0, 0);
$l9 = (namespace\__loadI64($l4 + 912));
$l10 = (namespace\__loadI64($l4 + 904));
$l6 = (namespace\__loadI32($l4 + 900));
$l11 = (namespace\__loadI32($l4 + 896));
if ((((namespace\__loadI328U($l4 + 4192)) < 2))) { goto B92; }
namespace\f171(($l4 + 4192) & 0xFFFFFFFF);
B92:
$l5 = (namespace\f69(($l4 + 4136) & 0xFFFFFFFF, 24, 3790437133));
namespace\__storeI64($l5 + 16, $l9);
namespace\__storeI64($l5 + 8, $l10);
namespace\__storeI32($l5 + 4, $l6);
namespace\__storeI32($l5, $l11);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B64:
if ((($l5 < 2))) { goto B62; }
B63:
namespace\f171(($l4 + 4248) & 0xFFFFFFFF);
B62:
F2289::run(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 2960) & 0xFFFFFFFF);
$l5 = (($l4 + 3128) & 0xFFFFFFFF) | 4;
$l9 = (F177::run(($l4 + 4192) & 0xFFFFFFFF));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l8))) { goto B118; }
namespace\__storeI64($l5, 0);
namespace\__storeI64($l5 + 8, 0);
namespace\__storeI32($l5 + 16, 0);
namespace\__storeI32($l4 + 3128, 1098293);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
F178::run(($l4 + 3128) & 0xFFFFFFFF, $l8);
$l6 = (namespace\f69(($l4 + 4136) & 0xFFFFFFFF, 24, 3790437133));
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l4 + 3144)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l4 + 3136)));
namespace\__storeI64($l6, (namespace\__loadI64($l4 + 3128)));
continue 1;
}
B118:
if ((((namespace\__loadI328U($l4 + 4192)) <= 1))) { goto B43; }
$l5 = ($l4 + 4192) & 0xFFFFFFFF;
goto B44;
B47:
if (((($l5 & 255) < 2))) { goto B45; }
B46:
namespace\f171(($l4 + 3016) & 0xFFFFFFFF);
B45:
if ((($l6 < 2))) { goto B41; }
goto B42;
B44:
namespace\f171($l5);
B43:
$l12 = (namespace\__loadI64($l4 + 4152));
$l13 = (namespace\__loadI32($l4 + 4136));
$l10 = (namespace\__loadI64($l4 + 4144));
if ((($l10 !== 0))) { goto B161; }
namespace\f315($l13, 0, $l12);
if ((((namespace\__loadI328U($l4 + 2960)) < 2))) { goto B167; }
namespace\f171(($l4 + 2960) & 0xFFFFFFFF);
B167:
namespace\f171(($l4 + 3016) & 0xFFFFFFFF);
goto B42;
B161:
F192::run(($l4 + 4248) & 0xFFFFFFFF, $l1, $l2, $l3);
$l14 = (namespace\__loadF64($l4 + 4248));
$l15 = (namespace\__loadF64($l4 + 4256));
$l16 = (namespace\__loadF64($l4 + 4264));
$l17 = (namespace\__loadF64($l4 + 4272));
$t39 = F190::run($l16, $l17);
$l18 = (F189::run(1.0, $t39 * (0.38)));
namespace\f175(($l4 + 2112) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1230456);
$l19 = (namespace\f188(($l4 + 2112) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l4 + 2112)) < 2))) { goto B191; }
namespace\f171(($l4 + 2112) & 0xFFFFFFFF);
B191:
$l17 = $l17 * (0.5);
$l16 = $l16 * (0.5);
namespace\f175(($l4 + 4136) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1245728);
$t44 = namespace\__loadI328U($l4 + 4144);
$l5 = (namespace\__loadI328U($l4 + 4136));
$l6 = (($l5 === 1)) ? $t44 : 2;
$l6 = ((int)((($l6 & 255) === 2))) | $l6;
$l19 = ($l19 + (-90.0)) * (3.141592653589793);
if ((($l5 < 2))) { goto B206; }
namespace\f171(($l4 + 4136) & 0xFFFFFFFF);
B206:
$l20 = $l15 + $l17;
$l21 = $l14 + $l16;
$l19 = namespace\__fdiv($l19, (180.0));
$l6 = $l6 ^ 1;
$l22 = 0;
$l23 = (F177::run(($l4 + 3016) & 0xFFFFFFFF));
$l15 = 0.0;
$l16 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === $l23))) { goto B220; }
F186::run(($l4 + 4080) & 0xFFFFFFFF, ($l4 + 3016) & 0xFFFFFFFF, $l22);
F2289::run(($l4 + 3968) & 0xFFFFFFFF, ($l4 + 4080) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4 + 4080)) < 2))) { goto B227; }
namespace\f171(($l4 + 4080) & 0xFFFFFFFF);
B227:
namespace\__copy($__bloodpdfEngineM, ($l4 + 4248) & 0xFFFFFFFF, ($l4 + 3968) & 0xFFFFFFFF, 56);
$l8 = 0;
$l7 = (F177::run(($l4 + 4248) & 0xFFFFFFFF));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ((($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l8))) { goto B241; }
F186::run(($l4 + 4024) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, $l8);
F210::run(($l4 + 3968) & 0xFFFFFFFF, ($l4 + 4024) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4 + 4024)) < 2))) { goto B248; }
namespace\f171(($l4 + 4024) & 0xFFFFFFFF);
B248:
namespace\__copy($__bloodpdfEngineM, ($l4 + 4192) & 0xFFFFFFFF, ($l4 + 3968) & 0xFFFFFFFF, 56);
$l5 = (namespace\__loadI328U($l4 + 4192));
if (($l5)) { goto B240; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B241:
if ((((namespace\__loadI328U($l4 + 4248)) < 2))) { goto B263; }
namespace\f171(($l4 + 4248) & 0xFFFFFFFF);
B263:
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
continue 2;
B240:
$l14 = (namespace\f188(($l4 + 4192) & 0xFFFFFFFF, 0.0));
if ((($l5 === 1))) { goto B274; }
namespace\f171(($l4 + 4192) & 0xFFFFFFFF);
B274:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l5 = $l6 & 1;
$l6 = 0;
$l16 = (F190::run(($l5) ? $l14 : $l16, $l14));
$l15 = (F189::run(($l5) ? $l14 : $l15, $l14));
continue 1;
}
break;
}
B220:
F191::run(($l4 + 872) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, $l16, $l15);
$l24 = (namespace\__loadF64($l4 + 888));
$l25 = (namespace\__loadF64($l4 + 880));
$l26 = (namespace\__loadF64($l4 + 872));
namespace\f175(($l4 + 2056) & 0xFFFFFFFF, ($l4 + 2960) & 0xFFFFFFFF, 1247072);
if ((((namespace\__loadI328U($l4 + 2960)) < 2))) { goto B299; }
namespace\f171(($l4 + 2960) & 0xFFFFFFFF);
B299:
$l6 = 0;
namespace\f182(($l4 + 848) & 0xFFFFFFFF, ($l4 + 2056) & 0xFFFFFFFF, 1054326, 0, 5, 0);
$l8 = (namespace\__loadI64($l4 + 864));
$l9 = (namespace\__loadI64($l4 + 856));
$l11 = (namespace\__loadI32($l4 + 852));
$l5 = (namespace\__loadI32($l4 + 848));
if ((((namespace\__loadI328U($l4 + 2056)) < 2))) { goto B315; }
namespace\f171(($l4 + 2056) & 0xFFFFFFFF);
B315:
namespace\__storeI32($l4 + 2940, $l11);
namespace\__storeI32($l4 + 2936, $l5);
namespace\__storeI64($l4 + 2952, $l8);
namespace\__storeI64($l4 + 2944, $l9);
$l11 = (int)(($l8 < -6917529027641081856));
if ((((($l11) ? (((($l8 >> 56) & 255)) & 31) : $l9) !== 5))) { goto B325; }
$l6 = (int)(((namespace\f21(($l11) ? (($l4 + 2936) & 0xFFFFFFFF) : $l5, 1054326, 5)) === 0));
B325:
if ((($l8 < 1))) { goto B332; }
namespace\f64(($l4 + 2936) & 0xFFFFFFFF);
B332:
$l27 = (int)(($l25 <= $l26));
if ((($l27 === 0))) { goto B338; }
$l16 = namespace\__u64tof($l10);
goto B337;
B338:
namespace\f175(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1248320);
namespace\f175(($l4 + 4024) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1247192);
$t78 = namespace\__loadI328U($l4 + 4032);
$l5 = (namespace\__loadI328U($l4 + 4024));
$l11 = (($l5 === 1)) ? $t78 : 2;
$l28 = ((int)((($l11 & 255) === 2))) | $l11;
if ((($l5 < 2))) { goto B352; }
namespace\f171(($l4 + 4024) & 0xFFFFFFFF);
B352:
$l11 = 0;
if (((($l28 & 1) === 0))) { goto B358; }
namespace\f175(($l4 + 3968) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1247192);
$t82 = namespace\__loadI328U($l4 + 3976);
$l5 = (namespace\__loadI328U($l4 + 3968));
$l11 = (($l5 === 1)) ? $t82 : 2;
$l11 = ((int)((($l11 & 255) === 2))) | $l11;
if ((($l5 < 2))) { goto B358; }
namespace\f171(($l4 + 3968) & 0xFFFFFFFF);
B358:
namespace\f175(($l4 + 3864) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1230648);
$l5 = (namespace\__loadI328U($l4 + 3872));
$l28 = (namespace\__loadI328U($l4 + 3864));
if ((($l28 < 2))) { goto B374; }
namespace\f171(($l4 + 3864) & 0xFFFFFFFF);
B374:
$l28 = (int)(($l28 === 1));
namespace\f175(($l4 + 3808) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1247288);
namespace\f175(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF, 1246208);
if ((((namespace\__loadI328U($l4 + 3808)) < 2))) { goto B384; }
namespace\f171(($l4 + 3808) & 0xFFFFFFFF);
B384:
$l5 = ($l28) ? $l5 : 2;
namespace\f182(($l4 + 824) & 0xFFFFFFFF, ($l4 + 4192) & 0xFFFFFFFF, 1060737, 0, 7, 0);
namespace\__storeI64($l4 + 3960, (namespace\__loadI64($l4 + 840)));
namespace\__storeI64($l4 + 3952, (namespace\__loadI64($l4 + 832)));
namespace\__storeI64($l4 + 3944, (namespace\__loadI64($l4 + 824)));
if ((((namespace\__loadI328U($l4 + 4192)) < 2))) { goto B398; }
namespace\f171(($l4 + 4192) & 0xFFFFFFFF);
B398:
$l28 = $l5 & 255;
namespace\f175(($l4 + 3752) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1247288);
if ((((namespace\__loadI328U($l4 + 4248)) < 2))) { goto B406; }
namespace\f171(($l4 + 4248) & 0xFFFFFFFF);
B406:
$l29 = $l6 ^ 1;
$l28 = (int)(($l28 === 2));
namespace\f175(($l4 + 3696) & 0xFFFFFFFF, ($l4 + 3752) & 0xFFFFFFFF, 1247936);
if ((((namespace\__loadI328U($l4 + 3752)) < 2))) { goto B415; }
namespace\f171(($l4 + 3752) & 0xFFFFFFFF);
B415:
$l5 = ($l28) ? $l29 : $l5;
$l30 = (namespace\f188(($l4 + 3696) & 0xFFFFFFFF, 1.0));
if ((((namespace\__loadI328U($l4 + 3696)) < 2))) { goto B424; }
namespace\f171(($l4 + 3696) & 0xFFFFFFFF);
B424:
$l17 = $l25 + ($l24 * (0.01));
$l31 = $l25 - $l26;
$l22 = namespace\__sat_u64((F189::run(1.0, \ceil((namespace\__fdiv($l31, $l24))))));
$l16 = namespace\__u64tof($l10);
$l28 = $l11 ^ 4294967295;
$l29 = $l5 & 1;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l22 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B440; }
$l14 = $l26 + ($l24 * (namespace\__u64tof($l7)));
if (((((int)(($l14 > $l17))) === 0))) { goto B445; }
if ((((namespace\__loadI64($l4 + 3960)) >= 1))) { goto B439; }
goto B438;
B445:
namespace\f175(($l4 + 3640) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246280);
$l5 = (namespace\__loadI328U($l4 + 3640));
$t108 = namespace\__loadI328U($l4 + 3648);
$l11 = ((int)(($l5 === 1))) & $t108;
if ((($l5 < 2))) { goto B459; }
namespace\f171(($l4 + 3640) & 0xFFFFFFFF);
B459:
$l14 = namespace\__fdiv((($l11) ? ($l25 - $l14) : ($l14 - $l26)), $l31);
$l15 = $l18 * ((($l14 < (0.0))) ? (0.0) : ((($l14 > (1.0))) ? (1.0) : $l14));
if ((($l28 | (((int)(($l15 > (0.0)))) ^ 4294967295)) & 1)) { goto B464; }
if ((($l29 === 0))) { goto B470; }
namespace\f180($l0, 1230408);
F201::run(($l4 + 640) & 0xFFFFFFFF, $l21);
$l8 = (namespace\__loadI64($l4 + 656));
namespace\__storeI64($l4 + 3632, $l8);
namespace\__storeI64($l4 + 3624, (namespace\__loadI64($l4 + 648)));
namespace\__storeI64($l4 + 3616, (namespace\__loadI64($l4 + 640)));
namespace\f180($l0, ($l4 + 3616) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B483; }
namespace\f64(($l4 + 3616) & 0xFFFFFFFF);
B483:
namespace\f180($l0, 1230096);
F201::run(($l4 + 616) & 0xFFFFFFFF, $l20);
$l8 = (namespace\__loadI64($l4 + 632));
namespace\__storeI64($l4 + 3608, $l8);
namespace\__storeI64($l4 + 3600, (namespace\__loadI64($l4 + 624)));
namespace\__storeI64($l4 + 3592, (namespace\__loadI64($l4 + 616)));
namespace\f180($l0, ($l4 + 3592) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B498; }
namespace\f64(($l4 + 3592) & 0xFFFFFFFF);
B498:
namespace\f180($l0, 1230120);
F201::run(($l4 + 592) & 0xFFFFFFFF, $l15);
$l8 = (namespace\__loadI64($l4 + 608));
namespace\__storeI64($l4 + 3584, $l8);
namespace\__storeI64($l4 + 3576, (namespace\__loadI64($l4 + 600)));
namespace\__storeI64($l4 + 3568, (namespace\__loadI64($l4 + 592)));
namespace\f180($l0, ($l4 + 3568) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B513; }
namespace\f64(($l4 + 3568) & 0xFFFFFFFF);
B513:
namespace\f180($l0, 1230216);
F183::run(($l4 + 568) & 0xFFFFFFFF, ($l4 + 3944) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l4 + 584));
namespace\__storeI64($l4 + 3560, $l8);
namespace\__storeI64($l4 + 3552, (namespace\__loadI64($l4 + 576)));
namespace\__storeI64($l4 + 3544, (namespace\__loadI64($l4 + 568)));
namespace\f180($l0, ($l4 + 3544) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B528; }
namespace\f64(($l4 + 3544) & 0xFFFFFFFF);
B528:
namespace\f180($l0, 1230432);
F201::run(($l4 + 544) & 0xFFFFFFFF, $l30);
$l8 = (namespace\__loadI64($l4 + 560));
namespace\__storeI64($l4 + 3536, $l8);
namespace\__storeI64($l4 + 3528, (namespace\__loadI64($l4 + 552)));
namespace\__storeI64($l4 + 3520, (namespace\__loadI64($l4 + 544)));
namespace\f180($l0, ($l4 + 3520) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B469; }
namespace\f64(($l4 + 3520) & 0xFFFFFFFF);
goto B469;
B470:
namespace\f180($l0, 1230336);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l8))) { goto B550; }
F2290::run(($l4 + 808) & 0xFFFFFFFF, $l21, $l20, $l15, $l19 + (namespace\__fdiv(((namespace\__u64tof($l8)) * (6.283185307179586)), $l16)));
$l14 = (namespace\__loadF64($l4 + 816));
$t134 = namespace\__loadF64($l4 + 808);
F201::run(($l4 + 784) & 0xFFFFFFFF, $t134);
$l9 = (namespace\__loadI64($l4 + 800));
namespace\__storeI64($l4 + 4152, $l9);
namespace\__storeI64($l4 + 4144, (namespace\__loadI64($l4 + 792)));
namespace\__storeI64($l4 + 4136, (namespace\__loadI64($l4 + 784)));
namespace\f180($l0, ($l4 + 4136) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B568; }
namespace\f64(($l4 + 4136) & 0xFFFFFFFF);
B568:
namespace\f95($l0, 44);
F201::run(($l4 + 760) & 0xFFFFFFFF, $l14);
$l9 = (namespace\__loadI64($l4 + 776));
namespace\__storeI64($l4 + 4096, $l9);
namespace\__storeI64($l4 + 4088, (namespace\__loadI64($l4 + 768)));
namespace\__storeI64($l4 + 4080, (namespace\__loadI64($l4 + 760)));
namespace\f180($l0, ($l4 + 4080) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B583; }
namespace\f64(($l4 + 4080) & 0xFFFFFFFF);
B583:
namespace\f95($l0, 32);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B550:
namespace\f180($l0, 1230504);
F183::run(($l4 + 736) & 0xFFFFFFFF, 1230312);
$l8 = (namespace\__loadI64($l4 + 752));
namespace\__storeI64($l4 + 3480, $l8);
namespace\__storeI64($l4 + 3472, (namespace\__loadI64($l4 + 744)));
namespace\__storeI64($l4 + 3464, (namespace\__loadI64($l4 + 736)));
namespace\f180($l0, ($l4 + 3464) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B603; }
namespace\f64(($l4 + 3464) & 0xFFFFFFFF);
B603:
namespace\f180($l0, 1230552);
F201::run(($l4 + 712) & 0xFFFFFFFF, 0.0);
$l8 = (namespace\__loadI64($l4 + 728));
namespace\__storeI64($l4 + 3424, $l8);
namespace\__storeI64($l4 + 3416, (namespace\__loadI64($l4 + 720)));
namespace\__storeI64($l4 + 3408, (namespace\__loadI64($l4 + 712)));
namespace\f180($l0, ($l4 + 3408) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B618; }
namespace\f64(($l4 + 3408) & 0xFFFFFFFF);
B618:
namespace\f180($l0, 1230168);
F183::run(($l4 + 688) & 0xFFFFFFFF, ($l4 + 3944) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l4 + 704));
namespace\__storeI64($l4 + 3368, $l8);
namespace\__storeI64($l4 + 3360, (namespace\__loadI64($l4 + 696)));
namespace\__storeI64($l4 + 3352, (namespace\__loadI64($l4 + 688)));
namespace\f180($l0, ($l4 + 3352) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B633; }
namespace\f64(($l4 + 3352) & 0xFFFFFFFF);
B633:
namespace\f180($l0, 1230432);
F201::run(($l4 + 664) & 0xFFFFFFFF, $l30);
$l8 = (namespace\__loadI64($l4 + 680));
namespace\__storeI64($l4 + 3312, $l8);
namespace\__storeI64($l4 + 3304, (namespace\__loadI64($l4 + 672)));
namespace\__storeI64($l4 + 3296, (namespace\__loadI64($l4 + 664)));
namespace\f180($l0, ($l4 + 3296) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B469; }
namespace\f64(($l4 + 3296) & 0xFFFFFFFF);
B469:
namespace\f180($l0, 1230384);
B464:
if (((((namespace\__loadI64($l0 + 8)) ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN)))) { goto B654; }
if ((((namespace\__loadI64($l4 + 3960)) < 1))) { goto B337; }
namespace\f64(($l4 + 3944) & 0xFFFFFFFF);
goto B337;
B654:
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
if ((($l7 !== 0))) { continue 1; }
break;
}
namespace\f45(903746784, 184);
namespace\__trap();
B440:
if ((((namespace\__loadI64($l4 + 3960)) < 1))) { goto B438; }
B439:
namespace\f64(($l4 + 3944) & 0xFFFFFFFF);
B438:
namespace\f175(($l4 + 4136) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246928);
namespace\f175(($l4 + 3464) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1247192);
$t166 = namespace\__loadI328U($l4 + 3472);
$l5 = (namespace\__loadI328U($l4 + 3464));
$l11 = (($l5 === 1)) ? $t166 : 2;
$l11 = ((int)((($l11 & 255) === 2))) | $l11;
if ((($l5 < 2))) { goto B685; }
namespace\f171(($l4 + 3464) & 0xFFFFFFFF);
B685:
if (((($l11 & 1) === 0))) { goto B692; }
namespace\f175(($l4 + 3408) & 0xFFFFFFFF, ($l4 + 4136) & 0xFFFFFFFF, 1247192);
$t170 = namespace\__loadI328U($l4 + 3416);
$l5 = (namespace\__loadI328U($l4 + 3408));
$l11 = (($l5 === 1)) ? $t170 : 2;
$l11 = ((($l11 & 255) === 2)) ? $l6 : $l11;
if ((($l5 < 2))) { goto B701; }
namespace\f171(($l4 + 3408) & 0xFFFFFFFF);
B701:
if (((($l11 & 1) === 0))) { goto B691; }
namespace\f175(($l4 + 4080) & 0xFFFFFFFF, ($l4 + 4136) & 0xFFFFFFFF, 1247288);
if ((((namespace\__loadI328U($l4 + 4136)) < 2))) { goto B709; }
namespace\f171(($l4 + 4136) & 0xFFFFFFFF);
B709:
namespace\f175(($l4 + 3352) & 0xFFFFFFFF, ($l4 + 4080) & 0xFFFFFFFF, 1246208);
namespace\f182(($l4 + 520) & 0xFFFFFFFF, ($l4 + 3352) & 0xFFFFFFFF, 1088843, 0, 7, 0);
namespace\__storeI64($l4 + 3936, (namespace\__loadI64($l4 + 536)));
namespace\__storeI64($l4 + 3928, (namespace\__loadI64($l4 + 528)));
namespace\__storeI64($l4 + 3920, (namespace\__loadI64($l4 + 520)));
if ((((namespace\__loadI328U($l4 + 3352)) < 2))) { goto B723; }
namespace\f171(($l4 + 3352) & 0xFFFFFFFF);
B723:
namespace\f175(($l4 + 3296) & 0xFFFFFFFF, ($l4 + 4080) & 0xFFFFFFFF, 1247936);
if ((((namespace\__loadI328U($l4 + 4080)) < 2))) { goto B730; }
namespace\f171(($l4 + 4080) & 0xFFFFFFFF);
B730:
$l17 = (namespace\f188(($l4 + 3296) & 0xFFFFFFFF, 1.0));
if ((((namespace\__loadI328U($l4 + 3296)) < 2))) { goto B738; }
namespace\f171(($l4 + 3296) & 0xFFFFFFFF);
B738:
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l8))) { goto B690; }
F2290::run(($l4 + 504) & 0xFFFFFFFF, $l21, $l20, $l18, $l19 + (namespace\__fdiv(((namespace\__u64tof($l8)) * (6.283185307179586)), $l16)));
$l14 = (namespace\__loadF64($l4 + 512));
$l15 = (namespace\__loadF64($l4 + 504));
namespace\f180($l0, 1230624);
F201::run(($l4 + 480) & 0xFFFFFFFF, $l21);
$l9 = (namespace\__loadI64($l4 + 496));
namespace\__storeI64($l4 + 3288, $l9);
namespace\__storeI64($l4 + 3280, (namespace\__loadI64($l4 + 488)));
namespace\__storeI64($l4 + 3272, (namespace\__loadI64($l4 + 480)));
namespace\f180($l0, ($l4 + 3272) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B764; }
namespace\f64(($l4 + 3272) & 0xFFFFFFFF);
B764:
namespace\f180($l0, 1230144);
F201::run(($l4 + 456) & 0xFFFFFFFF, $l20);
$l9 = (namespace\__loadI64($l4 + 472));
namespace\__storeI64($l4 + 3264, $l9);
namespace\__storeI64($l4 + 3256, (namespace\__loadI64($l4 + 464)));
namespace\__storeI64($l4 + 3248, (namespace\__loadI64($l4 + 456)));
namespace\f180($l0, ($l4 + 3248) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B779; }
namespace\f64(($l4 + 3248) & 0xFFFFFFFF);
B779:
namespace\f180($l0, 1230528);
F201::run(($l4 + 432) & 0xFFFFFFFF, $l15);
$l9 = (namespace\__loadI64($l4 + 448));
namespace\__storeI64($l4 + 3240, $l9);
namespace\__storeI64($l4 + 3232, (namespace\__loadI64($l4 + 440)));
namespace\__storeI64($l4 + 3224, (namespace\__loadI64($l4 + 432)));
namespace\f180($l0, ($l4 + 3224) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B794; }
namespace\f64(($l4 + 3224) & 0xFFFFFFFF);
B794:
namespace\f180($l0, 1230192);
F201::run(($l4 + 408) & 0xFFFFFFFF, $l14);
$l9 = (namespace\__loadI64($l4 + 424));
namespace\__storeI64($l4 + 3216, $l9);
namespace\__storeI64($l4 + 3208, (namespace\__loadI64($l4 + 416)));
namespace\__storeI64($l4 + 3200, (namespace\__loadI64($l4 + 408)));
namespace\f180($l0, ($l4 + 3200) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B809; }
namespace\f64(($l4 + 3200) & 0xFFFFFFFF);
B809:
namespace\f180($l0, 1230168);
F183::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 3920) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l4 + 400));
namespace\__storeI64($l4 + 3192, $l9);
namespace\__storeI64($l4 + 3184, (namespace\__loadI64($l4 + 392)));
namespace\__storeI64($l4 + 3176, (namespace\__loadI64($l4 + 384)));
namespace\f180($l0, ($l4 + 3176) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B824; }
namespace\f64(($l4 + 3176) & 0xFFFFFFFF);
B824:
namespace\f180($l0, 1230432);
F201::run(($l4 + 360) & 0xFFFFFFFF, $l17);
$l9 = (namespace\__loadI64($l4 + 376));
namespace\__storeI64($l4 + 3168, $l9);
namespace\__storeI64($l4 + 3160, (namespace\__loadI64($l4 + 368)));
namespace\__storeI64($l4 + 3152, (namespace\__loadI64($l4 + 360)));
namespace\f180($l0, ($l4 + 3152) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B839; }
namespace\f64(($l4 + 3152) & 0xFFFFFFFF);
B839:
namespace\f180($l0, 1230384);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B692:
if ((((namespace\__loadI328U($l4 + 4136)) < 2))) { goto B337; }
namespace\f171(($l4 + 4136) & 0xFFFFFFFF);
goto B337;
B691:
if ((((namespace\__loadI328U($l4 + 4136)) < 2))) { goto B337; }
namespace\f171(($l4 + 4136) & 0xFFFFFFFF);
goto B337;
B690:
if ((((namespace\__loadI64($l4 + 3936)) < 1))) { goto B337; }
namespace\f64(($l4 + 3920) & 0xFFFFFFFF);
B337:
namespace\f175(($l4 + 2880) & 0xFFFFFFFF, $l1, 1246424);
namespace\f175(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1230480);
namespace\f175(($l4 + 2000) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1247192);
$t219 = namespace\__loadI328U($l4 + 2008);
$l5 = (namespace\__loadI328U($l4 + 2000));
$l11 = (($l5 === 1)) ? $t219 : 2;
$l11 = ((int)((($l11 & 255) === 2))) | $l11;
if ((($l5 < 2))) { goto B874; }
namespace\f171(($l4 + 2000) & 0xFFFFFFFF);
B874:
$l17 = namespace\__fdiv((6.283185307179586), $l16);
if (((($l11 & 1) === 0))) { goto B883; }
namespace\f175(($l4 + 1944) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, 1247192);
$t223 = namespace\__loadI328U($l4 + 1952);
$l5 = (namespace\__loadI328U($l4 + 1944));
$l11 = (($l5 === 1)) ? $t223 : 2;
$l11 = ((($l11 & 255) === 2)) ? $l6 : $l11;
if ((($l5 < 2))) { goto B892; }
namespace\f171(($l4 + 1944) & 0xFFFFFFFF);
B892:
if (((($l11 & 1) === 0))) { goto B882; }
namespace\f175(($l4 + 1888) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, 1246088);
$l14 = (namespace\f188(($l4 + 1888) & 0xFFFFFFFF, 10.0));
if ((((namespace\__loadI328U($l4 + 1888)) < 2))) { goto B902; }
namespace\f171(($l4 + 1888) & 0xFFFFFFFF);
B902:
$l32 = $l18 + $l14;
$l5 = $l13;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l8))) { goto B911; }
$l31 = $l19 + ($l17 * (namespace\__u64tof($l8)));
F2290::run(($l4 + 344) & 0xFFFFFFFF, $l21, $l20, $l32, $l31);
$l9 = (namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF)));
$t232 = namespace\__loadI64((($l5 + 8) & 0xFFFFFFFF));
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t232) === 0))) { goto B918; }
$l15 = (namespace\__loadF64($l4 + 352));
$l16 = (namespace\__loadF64($l4 + 344));
namespace\f175(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, 1246784);
namespace\f175(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF, 1246784);
$l14 = (namespace\f188(($l4 + 4248) & 0xFFFFFFFF, 11.0));
if ((((namespace\__loadI328U($l4 + 4248)) < 2))) { goto B932; }
namespace\f171(($l4 + 4248) & 0xFFFFFFFF);
B932:
$l14 = (namespace\f188(($l4 + 4192) & 0xFFFFFFFF, $l14));
if ((((namespace\__loadI328U($l4 + 4192)) < 2))) { goto B940; }
namespace\f171(($l4 + 4192) & 0xFFFFFFFF);
B940:
$l30 = $l3 + ($l14 * (-0.35));
$l15 = (($l15 < $l14)) ? $l14 : ((($l15 > $l30)) ? $l30 : $l15);
$l30 = $l14 * (0.5);
$l33 = $l30 + (2.0);
$l30 = ($l2 - $l30) + (-2.0);
$l16 = (($l16 < $l33)) ? $l33 : ((($l16 > $l30)) ? $l30 : $l16);
if (((((int)(((F211::run($l31)) > (0.25)))) === 0))) { goto B953; }
$l9 = 5;
$l11 = 1050826;
goto B952;
B953:
$l11 = (int)(((F211::run($l31)) < (-0.25)));
$l9 = ($l11) ? 3 : 6;
$l11 = ($l11) ? 1059877 : 1059021;
B952:
namespace\__store24($l4 + 4136, 0, $l9, $l11);
F197::run($l0, $l5, $l16, $l15, ($l4 + 4136) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF, $l14, 1248464);
B918:
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B911:
if ((((namespace\__loadI328U($l4 + 2824)) < 2))) { goto B880; }
goto B881;
B883:
if ((((namespace\__loadI328U($l4 + 2824)) >= 2))) { goto B881; }
goto B880;
B882:
if ((((namespace\__loadI328U($l4 + 2824)) < 2))) { goto B880; }
B881:
namespace\f171(($l4 + 2824) & 0xFFFFFFFF);
B880:
namespace\f315($l13, $l10, $l12);
namespace\f175(($l4 + 1832) & 0xFFFFFFFF, $l1, 1245656);
F185::run($l0, ($l4 + 1832) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4 + 1832)) < 2))) { goto B996; }
namespace\f171(($l4 + 1832) & 0xFFFFFFFF);
B996:
namespace\f175(($l4 + 1776) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246280);
$l5 = (namespace\__loadI328U($l4 + 1776));
$l11 = (int)(($l5 === 1));
$l28 = (namespace\__loadI328U($l4 + 1784));
if ((($l5 < 2))) { goto B1008; }
namespace\f171(($l4 + 1776) & 0xFFFFFFFF);
B1008:
$l11 = $l11 & $l28;
$l34 = $l17 * (0.5);
$l31 = $l25 - $l26;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t256 = F177::run(($l4 + 3016) & 0xFFFFFFFF);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t256 ^ \PHP_INT_MIN)))) { goto B1017; }
F186::run(($l4 + 2768) & 0xFFFFFFFF, ($l4 + 3016) & 0xFFFFFFFF, $l23);
F2289::run(($l4 + 2712) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF);
namespace\f175(($l4 + 2656) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1246304);
namespace\f175(($l4 + 2600) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1247288);
namespace\f175(($l4 + 2544) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1245440);
namespace\f175(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2656) & 0xFFFFFFFF, 1246208);
namespace\f175(($l4 + 1720) & 0xFFFFFFFF, ($l4 + 2600) & 0xFFFFFFFF, 1246208);
F200::run(($l4 + 160) & 0xFFFFFFFF, $l1, $l23);
$t258 = namespace\__loadI32($l4 + 160);
$t259 = namespace\__loadI32($l4 + 164);
$t260 = namespace\__loadI64($l4 + 168);
$t261 = namespace\__loadI64($l4 + 176);
namespace\f182(($l4 + 136) & 0xFFFFFFFF, ($l4 + 1720) & 0xFFFFFFFF, $t258, $t259, $t260, $t261);
$l8 = (namespace\__loadI64($l4 + 152));
$l9 = (namespace\__loadI64($l4 + 144));
$l5 = (namespace\__loadI32($l4 + 140));
$l28 = (namespace\__loadI32($l4 + 136));
if ((((namespace\__loadI328U($l4 + 1720)) < 2))) { goto B1044; }
namespace\f171(($l4 + 1720) & 0xFFFFFFFF);
B1044:
namespace\__copy($__bloodpdfEngineM, ($l4 + 1664) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 56);
namespace\f182(($l4 + 112) & 0xFFFFFFFF, ($l4 + 1664) & 0xFFFFFFFF, $l28, $l5, $l9, $l8);
$l12 = (namespace\__loadI64($l4 + 128));
$l8 = (namespace\__loadI64($l4 + 120));
$l5 = (namespace\__loadI32($l4 + 116));
$l28 = (namespace\__loadI32($l4 + 112));
if ((((namespace\__loadI328U($l4 + 1664)) < 2))) { goto B1060; }
namespace\f171(($l4 + 1664) & 0xFFFFFFFF);
B1060:
namespace\__storeI64($l4 + 2536, $l12);
namespace\__storeI64($l4 + 2528, $l8);
namespace\__storeI32($l4 + 2524, $l5);
namespace\__storeI32($l4 + 2520, $l28);
namespace\f175(($l4 + 1608) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1247024);
namespace\f182(($l4 + 88) & 0xFFFFFFFF, ($l4 + 1608) & 0xFFFFFFFF, 1059028, 0, 6, 0);
$l35 = (namespace\__loadI64($l4 + 104));
$l8 = (namespace\__loadI64($l4 + 96));
$l5 = (namespace\__loadI32($l4 + 92));
$l28 = (namespace\__loadI32($l4 + 88));
if ((((namespace\__loadI328U($l4 + 1608)) < 2))) { goto B1080; }
namespace\f171(($l4 + 1608) & 0xFFFFFFFF);
B1080:
namespace\__storeI64($l4 + 2512, $l35);
namespace\__storeI64($l4 + 2504, $l8);
namespace\__storeI32($l4 + 2500, $l5);
namespace\__storeI32($l4 + 2496, $l28);
namespace\f175(($l4 + 1552) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1246760);
$l30 = (namespace\f188(($l4 + 1552) & 0xFFFFFFFF, 6.0));
if ((((namespace\__loadI328U($l4 + 1552)) < 2))) { goto B1093; }
namespace\f171(($l4 + 1552) & 0xFFFFFFFF);
B1093:
namespace\f175(($l4 + 1496) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1245512);
$l33 = (namespace\f188(($l4 + 1496) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l4 + 1496)) < 2))) { goto B1102; }
namespace\f171(($l4 + 1496) & 0xFFFFFFFF);
B1102:
namespace\f175(($l4 + 1440) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1247912);
$t286 = namespace\__loadI328U($l4 + 1448);
$l28 = (namespace\__loadI328U($l4 + 1440));
$l5 = (($l28 === 1)) ? $t286 : 2;
if ((($l28 < 2))) { goto B1113; }
namespace\f171(($l4 + 1440) & 0xFFFFFFFF);
B1113:
$l28 = $l5 & 255;
namespace\f175(($l4 + 1384) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1245800);
$l13 = (namespace\__loadI328U($l4 + 1384));
$l29 = (int)(($l13 === 1));
$l36 = (namespace\__loadI328U($l4 + 1392));
if ((($l13 < 2))) { goto B1125; }
namespace\f171(($l4 + 1384) & 0xFFFFFFFF);
B1125:
$l28 = (int)(($l28 === 2));
$l13 = $l29 & $l36;
namespace\f175(($l4 + 2440) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1247792);
$t292 = namespace\__loadI328U($l4 + 2448);
$l29 = (namespace\__loadI328U($l4 + 2440));
$l32 = (namespace\f188(($l4 + 2440) & 0xFFFFFFFF, (($l29 === 1)) ? (($t292 & 1) ? (0.5) : (0.0)) : (0.0)));
if ((($l29 < 2))) { goto B1138; }
namespace\f171(($l4 + 2440) & 0xFFFFFFFF);
B1138:
$l29 = $l28 | $l5;
$l8 = 0;
namespace\__zero24($l4 + 2416);
namespace\f175(($l4 + 2360) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1234872);
namespace\__zero24($l4 + 2336);
$l9 = 0;
$l28 = $l13 ^ 1;
if (((($l6 & $l28) !== 1))) { goto B1153; }
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 !== $l9))) { goto B1160; }
$l9 = 0;
goto B1153;
B1160:
F186::run(($l4 + 1328) & 0xFFFFFFFF, ($l4 + 2712) & 0xFFFFFFFF, $l9);
F210::run(($l4 + 1272) & 0xFFFFFFFF, ($l4 + 1328) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4 + 1328)) < 2))) { goto B1168; }
namespace\f171(($l4 + 1328) & 0xFFFFFFFF);
B1168:
$l5 = (namespace\__loadI328U($l4 + 1272));
if ((($l5 < 2))) { goto B1174; }
namespace\f171(($l4 + 1272) & 0xFFFFFFFF);
B1174:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
if (($l5)) { continue 1; }
break;
}
B1153:
$l28 = ($l6 & $l29) & $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l8))) { goto B1195; }
$l7 = namespace\__remu64(((\is_int($v64 = $l9 + $l8) ? $v64 : namespace\__add64($l9, $l8))), $l10);
F186::run(($l4 + 2280) & 0xFFFFFFFF, ($l4 + 2712) & 0xFFFFFFFF, $l7);
F210::run(($l4 + 2224) & 0xFFFFFFFF, ($l4 + 2280) & 0xFFFFFFFF);
$l5 = (namespace\__loadI328U($l4 + 2224));
if (($l5)) { goto B1194; }
if ((((namespace\__loadI328U($l4 + 2280)) < 2))) { goto B1205; }
namespace\f171(($l4 + 2280) & 0xFFFFFFFF);
B1205:
if ((($l28 === 0))) { goto B1193; }
$t309 = namespace\__loadI32($l4 + 2336);
$t310 = namespace\__loadI64($l4 + 2344);
F2291::run($l0, $t309, $t310, 0, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF, ($l4 + 2544) & 0xFFFFFFFF, $l32);
namespace\__storeI64($l4 + 2344, 0);
goto B1193;
B1195:
if ((((namespace\__loadI328U($l4 + 2360)) < 2))) { goto B1219; }
namespace\f171(($l4 + 2360) & 0xFFFFFFFF);
B1219:
if ((($l35 < 1))) { goto B1225; }
namespace\f64(($l4 + 2496) & 0xFFFFFFFF);
B1225:
if ((((namespace\__loadI328U($l4 + 2656)) < 2))) { goto B1230; }
namespace\f171(($l4 + 2656) & 0xFFFFFFFF);
B1230:
if ((((namespace\__loadI328U($l4 + 2712)) < 2))) { goto B1236; }
namespace\f171(($l4 + 2712) & 0xFFFFFFFF);
B1236:
if ((((namespace\__loadI328U($l4 + 2768)) >= 2))) { goto B1189; }
goto B1188;
B1194:
$l14 = (namespace\f188(($l4 + 2224) & 0xFFFFFFFF, 0.0));
if ((($l5 === 1))) { goto B1249; }
namespace\f171(($l4 + 2224) & 0xFFFFFFFF);
B1249:
namespace\f175(($l4 + 1216) & 0xFFFFFFFF, ($l4 + 2280) & 0xFFFFFFFF, 1246304);
$l14 = namespace\__fdiv((($l11) ? ($l25 - $l14) : ($l14 - $l26)), $l31);
$l15 = (($l14 > (1.0))) ? (1.0) : $l14;
$l5 = (int)(($l14 < (0.0)));
$l16 = $l17 * (namespace\__u64tof($l7));
F203::run(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2656) & 0xFFFFFFFF, ($l4 + 1216) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4 + 1216)) < 2))) { goto B1260; }
namespace\f171(($l4 + 1216) & 0xFFFFFFFF);
B1260:
$l14 = ($l5) ? (0.0) : $l15;
$l15 = $l19 + $l16;
namespace\__copy($__bloodpdfEngineM, ($l4 + 2168) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 56);
if ((($l6 === 0))) { goto B1274; }
$l2 = $l18 * $l14;
F2290::run(($l4 + 24) & 0xFFFFFFFF, $l21, $l20, $l2, $l15);
$l14 = (namespace\__loadF64($l4 + 32));
$l16 = (namespace\__loadF64($l4 + 24));
namespace\f175(($l4 + 1160) & 0xFFFFFFFF, ($l4 + 2280) & 0xFFFFFFFF, 1246760);
$l3 = (namespace\f188(($l4 + 1160) & 0xFFFFFFFF, $l30));
if ((((namespace\__loadI328U($l4 + 1160)) < 2))) { goto B1286; }
namespace\f171(($l4 + 1160) & 0xFFFFFFFF);
B1286:
F204::run(($l4 + 2416) & 0xFFFFFFFF, $l16, $l14, $l3, ($l4 + 2496) & 0xFFFFFFFF, $l33, ($l4 + 2168) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4 + 2168)) < 2))) { goto B1293; }
namespace\f171(($l4 + 2168) & 0xFFFFFFFF);
B1293:
if ((((namespace\__loadI328U($l4 + 2360)) !== 4))) { goto B1273; }
$t334 = F177::run(($l4 + 2360) & 0xFFFFFFFF);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t334 ^ \PHP_INT_MIN)))) { goto B1272; }
namespace\f175(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2280) & 0xFFFFFFFF, 1246760);
if ((((namespace\__loadI328U($l4 + 2280)) < 2))) { goto B1306; }
namespace\f171(($l4 + 2280) & 0xFFFFFFFF);
B1306:
namespace\__copy($__bloodpdfEngineM, ($l4 + 1104) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 56);
$l3 = (namespace\f188(($l4 + 1104) & 0xFFFFFFFF, $l30));
if ((((namespace\__loadI328U($l4 + 1104)) < 2))) { goto B1315; }
namespace\f171(($l4 + 1104) & 0xFFFFFFFF);
B1315:
F186::run(($l4 + 1048) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, $l7);
namespace\f182($l4, ($l4 + 1048) & 0xFFFFFFFF, 1098293, 0, 0, 0);
$l3 = $l3 * (0.5);
$l7 = (namespace\__loadI64($l4 + 16));
$l22 = (namespace\__loadI64($l4 + 8));
$l5 = (namespace\__loadI32($l4 + 4));
$l13 = (namespace\__loadI32($l4));
if ((((namespace\__loadI328U($l4 + 1048)) < 2))) { goto B1332; }
namespace\f171(($l4 + 1048) & 0xFFFFFFFF);
B1332:
namespace\__storeI64($l4 + 1040, $l7);
namespace\__storeI64($l4 + 1032, $l22);
namespace\__storeI32($l4 + 1028, $l5);
namespace\__storeI32($l4 + 1024, $l13);
F219::run(($l4 + 2416) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, ($l4 + 1024) & 0xFFFFFFFF, $l21, $l20, $l15, $l2 - $l3, $l2 + $l3, ($l4 + 2880) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1040)) < 1))) { goto B1271; }
namespace\f64(($l4 + 1024) & 0xFFFFFFFF);
goto B1271;
B1274:
if ((((namespace\__loadI328U($l4 + 2280)) < 2))) { goto B1349; }
namespace\f171(($l4 + 2280) & 0xFFFFFFFF);
B1349:
if (((((int)(($l14 > (0.0)))) === 0))) { goto B1270; }
namespace\f180($l0, 1235064);
$l14 = $l18 * $l14;
F213::run($l0, $l21, $l20, 0.0, $l14, $l15, $l17 + $l15, 1);
namespace\f180($l0, 1235448);
F200::run(($l4 + 64) & 0xFFFFFFFF, $l1, $l7);
$l22 = (namespace\__loadI64($l4 + 80));
namespace\__storeI64($l4 + 1016, $l22);
namespace\__storeI64($l4 + 1008, (namespace\__loadI64($l4 + 72)));
namespace\__storeI64($l4 + 1000, (namespace\__loadI64($l4 + 64)));
F2287::run($l0, ($l4 + 2168) & 0xFFFFFFFF, ($l4 + 1000) & 0xFFFFFFFF);
if ((($l22 < 1))) { goto B1370; }
namespace\f64(($l4 + 1000) & 0xFFFFFFFF);
B1370:
if ((((namespace\__loadI328U($l4 + 2168)) < 2))) { goto B1375; }
namespace\f171(($l4 + 2168) & 0xFFFFFFFF);
B1375:
if ((((namespace\__loadI328U($l4 + 2360)) !== 4))) { goto B1269; }
$t360 = F177::run(($l4 + 2360) & 0xFFFFFFFF);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t360 ^ \PHP_INT_MIN)))) { goto B1269; }
F186::run(($l4 + 944) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, $l7);
namespace\f182(($l4 + 40) & 0xFFFFFFFF, ($l4 + 944) & 0xFFFFFFFF, 1098293, 0, 0, 0);
$l15 = $l34 + $l15;
$l7 = (namespace\__loadI64($l4 + 56));
$l22 = (namespace\__loadI64($l4 + 48));
$l5 = (namespace\__loadI32($l4 + 44));
$l13 = (namespace\__loadI32($l4 + 40));
if ((((namespace\__loadI328U($l4 + 944)) < 2))) { goto B1398; }
namespace\f171(($l4 + 944) & 0xFFFFFFFF);
B1398:
namespace\__storeI64($l4 + 936, $l7);
namespace\__storeI64($l4 + 928, $l22);
namespace\__storeI32($l4 + 924, $l5);
namespace\__storeI32($l4 + 920, $l13);
F219::run(($l4 + 2416) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, ($l4 + 920) & 0xFFFFFFFF, $l21, $l20, $l15, 0.0, $l14, ($l4 + 2880) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 936)) < 1))) { goto B1269; }
namespace\f64(($l4 + 920) & 0xFFFFFFFF);
goto B1269;
B1273:
if ((((namespace\__loadI328U($l4 + 2280)) < 2))) { goto B1271; }
namespace\f171(($l4 + 2280) & 0xFFFFFFFF);
goto B1271;
B1272:
if ((((namespace\__loadI328U($l4 + 2280)) < 2))) { goto B1271; }
namespace\f171(($l4 + 2280) & 0xFFFFFFFF);
B1271:
$l5 = (namespace\f69(($l4 + 2336) & 0xFFFFFFFF, 16, 1394500163));
namespace\__storeF64($l5 + 8, $l14);
namespace\__storeF64($l5, $l16);
goto B1269;
B1270:
if ((((namespace\__loadI328U($l4 + 2168)) < 2))) { goto B1269; }
namespace\f171(($l4 + 2168) & 0xFFFFFFFF);
B1269:
$t377 = namespace\__loadI64($l0 + 8);
$t378 = namespace\__loadI64($l4 + 2424);
if ((namespace\__ltu64(16777216, ((\is_int($v64 = $t377 + $t378) ? $v64 : namespace\__add64($t377, $t378)))))) { goto B1190; }
B1193:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B1190:
if ((((namespace\__loadI328U($l4 + 2360)) < 2))) { goto B1446; }
namespace\f171(($l4 + 2360) & 0xFFFFFFFF);
B1446:
if ((($l35 < 1))) { goto B1452; }
namespace\f64(($l4 + 2496) & 0xFFFFFFFF);
B1452:
if ((((namespace\__loadI328U($l4 + 2656)) < 2))) { goto B1457; }
namespace\f171(($l4 + 2656) & 0xFFFFFFFF);
B1457:
if ((((namespace\__loadI328U($l4 + 2712)) < 2))) { goto B1463; }
namespace\f171(($l4 + 2712) & 0xFFFFFFFF);
B1463:
if ((((namespace\__loadI328U($l4 + 2768)) < 2))) { goto B1188; }
B1189:
namespace\f171(($l4 + 2768) & 0xFFFFFFFF);
B1188:
if ((($l6 === 0))) { goto B1479; }
if (((($l29 & 1) === 0))) { goto B1478; }
if (((((int)(($l9 === 0))) === 0))) { goto B1477; }
$l5 = (namespace\__loadI32($l4 + 2336));
$t393 = namespace\__loadI64($l4 + 2344);
F2291::run($l0, $l5, $t393, 1, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF, ($l4 + 2544) & 0xFFFFFFFF, $l32);
if ((((namespace\__loadI64($l4 + 2352)) === 0))) { goto B1490; }
namespace\f80($l5);
B1490:
if ((($l12 < 1))) { goto B1496; }
namespace\f64(($l4 + 2520) & 0xFFFFFFFF);
B1496:
if ((((namespace\__loadI328U($l4 + 2544)) < 2))) { goto B1501; }
namespace\f171(($l4 + 2544) & 0xFFFFFFFF);
B1501:
if ((((namespace\__loadI328U($l4 + 2600)) >= 2))) { goto B1476; }
goto B1475;
B1479:
if ((((namespace\__loadI64($l4 + 2352)) === 0))) { goto B1512; }
namespace\f80((namespace\__loadI6432U($l4 + 2336)));
B1512:
if ((($l12 < 1))) { goto B1519; }
namespace\f64(($l4 + 2520) & 0xFFFFFFFF);
B1519:
if ((((namespace\__loadI328U($l4 + 2544)) < 2))) { goto B1524; }
namespace\f171(($l4 + 2544) & 0xFFFFFFFF);
B1524:
if ((((namespace\__loadI328U($l4 + 2600)) >= 2))) { goto B1476; }
goto B1475;
B1478:
if ((((namespace\__loadI64($l4 + 2352)) === 0))) { goto B1535; }
namespace\f80((namespace\__loadI6432U($l4 + 2336)));
B1535:
if ((($l12 < 1))) { goto B1542; }
namespace\f64(($l4 + 2520) & 0xFFFFFFFF);
B1542:
if ((((namespace\__loadI328U($l4 + 2544)) < 2))) { goto B1547; }
namespace\f171(($l4 + 2544) & 0xFFFFFFFF);
B1547:
if ((((namespace\__loadI328U($l4 + 2600)) >= 2))) { goto B1476; }
goto B1475;
B1477:
if ((((namespace\__loadI64($l4 + 2352)) === 0))) { goto B1558; }
namespace\f80((namespace\__loadI6432U($l4 + 2336)));
B1558:
if ((($l12 < 1))) { goto B1565; }
namespace\f64(($l4 + 2520) & 0xFFFFFFFF);
B1565:
if ((((namespace\__loadI328U($l4 + 2544)) < 2))) { goto B1570; }
namespace\f171(($l4 + 2544) & 0xFFFFFFFF);
B1570:
if ((((namespace\__loadI328U($l4 + 2600)) < 2))) { goto B1475; }
B1476:
namespace\f171(($l4 + 2600) & 0xFFFFFFFF);
B1475:
$l5 = (namespace\__loadI32($l4 + 2416));
$l8 = (namespace\__loadI64($l4 + 2424));
namespace\f205($l0, (($l8 === 0)) ? 1299584 : $l5, $l8);
if ((((namespace\__loadI64($l4 + 2432)) === 0))) { goto B1587; }
namespace\f80($l5);
B1587:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
if (((((namespace\__loadI64($l0 + 8)) ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
if ((((namespace\__loadI328U($l4 + 2880)) < 2))) { goto B1599; }
namespace\f171(($l4 + 2880) & 0xFFFFFFFF);
B1599:
if ((((namespace\__loadI328U($l4 + 3016)) < 2))) { goto B1605; }
namespace\f171(($l4 + 3016) & 0xFFFFFFFF);
B1605:
if ((((namespace\__loadI328U($l4 + 3072)) >= 2))) { goto B42; }
goto B41;
B1017:
if ((((namespace\__loadI328U($l4 + 3016)) < 2))) { goto B1616; }
namespace\f171(($l4 + 3016) & 0xFFFFFFFF);
B1616:
namespace\f175(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1247192);
$t439 = namespace\__loadI328U($l4 + 4200);
$l5 = (namespace\__loadI328U($l4 + 4192));
$l6 = (($l5 === 1)) ? $t439 : 2;
$l6 = ((int)((($l6 & 255) === 2))) | $l6;
if ((($l5 < 2))) { goto B1628; }
namespace\f171(($l4 + 4192) & 0xFFFFFFFF);
B1628:
if (((($l6 & 1) === 0))) { goto B1633; }
namespace\f175(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1248248);
namespace\f175(($l4 + 4136) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1247192);
$t443 = namespace\__loadI328U($l4 + 4144);
$l5 = (namespace\__loadI328U($l4 + 4136));
$l6 = (($l5 === 1)) ? $t443 : 2;
$l6 = ((int)((($l6 & 255) === 2))) | $l6;
if ((($l5 < 2))) { goto B1643; }
namespace\f171(($l4 + 4136) & 0xFFFFFFFF);
B1643:
if (($l6 & 1)) { goto B1649; }
if ((((namespace\__loadI328U($l4 + 4248)) < 2))) { goto B1633; }
goto B1648;
B1649:
if (($l27)) { goto B1659; }
if ((($l24 <= (0.0)))) { goto B1659; }
$l3 = $l25 + ($l24 * (0.01));
$l22 = namespace\__sat_u64((F189::run(1.0, \ceil((namespace\__fdiv($l31, $l24))))));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l22 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1658; }
$l14 = $l26 + ($l24 * (namespace\__u64tof($l8)));
if (((((int)(($l14 > $l3))) === 0))) { goto B1672; }
if ((((namespace\__loadI328U($l4 + 4248)) >= 2))) { goto B1648; }
goto B1633;
B1672:
namespace\f175(($l4 + 4080) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246280);
$l5 = (namespace\__loadI328U($l4 + 4080));
$t457 = namespace\__loadI328U($l4 + 4088);
$l6 = ((int)(($l5 === 1))) & $t457;
if ((($l5 < 2))) { goto B1686; }
namespace\f171(($l4 + 4080) & 0xFFFFFFFF);
B1686:
$l15 = namespace\__fdiv((($l6) ? ($l25 - $l14) : ($l14 - $l26)), $l31);
F2290::run(($l4 + 328) & 0xFFFFFFFF, $l21, $l20, $l18 * ((($l15 < (0.0))) ? (0.0) : ((($l15 > (1.0))) ? (1.0) : $l15)), $l19);
$l15 = (namespace\__loadF64($l4 + 336));
$l16 = (namespace\__loadF64($l4 + 328));
namespace\f175(($l4 + 4024) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1247264);
F201::run(($l4 + 304) & 0xFFFFFFFF, $l14);
$l9 = (namespace\__loadI64($l4 + 320));
namespace\__storeI64($l4 + 3768, $l9);
namespace\__storeI64($l4 + 3760, (namespace\__loadI64($l4 + 312)));
namespace\__storeI64($l4 + 3752, (namespace\__loadI64($l4 + 304)));
F216::run(($l4 + 280) & 0xFFFFFFFF, ($l4 + 4024) & 0xFFFFFFFF, 1245920, 1245920, ($l4 + 3752) & 0xFFFFFFFF, 1245920);
$l10 = (namespace\__loadI64($l4 + 296));
$l7 = (namespace\__loadI64($l4 + 288));
$l5 = (namespace\__loadI32($l4 + 284));
$l6 = (namespace\__loadI32($l4 + 280));
if ((((namespace\__loadI328U($l4 + 4024)) < 2))) { goto B1715; }
namespace\f171(($l4 + 4024) & 0xFFFFFFFF);
B1715:
if ((($l9 < 1))) { goto B1721; }
namespace\f64(($l4 + 3752) & 0xFFFFFFFF);
B1721:
namespace\__storeI64($l4 + 3880, $l10);
namespace\__storeI64($l4 + 3872, $l7);
namespace\__storeI32($l4 + 3868, $l5);
namespace\__storeI32($l4 + 3864, $l6);
namespace\f175(($l4 + 3968) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1246784);
$l14 = (namespace\f188(($l4 + 3968) & 0xFFFFFFFF, 10.0));
if ((((namespace\__loadI328U($l4 + 3968)) < 2))) { goto B1733; }
namespace\f171(($l4 + 3968) & 0xFFFFFFFF);
B1733:
$l9 = (F218::run(($l4 + 3864) & 0xFFFFFFFF));
namespace\__store24($l4 + 3808, 0, 9, 1091300);
$l17 = (($l14 * (namespace\__u64tof($l9))) * (0.6)) + (4.0);
F201::run(($l4 + 256) & 0xFFFFFFFF, $l16 + ($l17 * (-0.5)));
namespace\__storeI64($l4 + 3712, (namespace\__loadI64($l4 + 272)));
namespace\__storeI64($l4 + 3704, (namespace\__loadI64($l4 + 264)));
namespace\__storeI64($l4 + 3696, (namespace\__loadI64($l4 + 256)));
namespace\f184(($l4 + 3696) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 3712)) < 1))) { goto B1754; }
namespace\f64(($l4 + 3696) & 0xFFFFFFFF);
B1754:
namespace\f179(($l4 + 3808) & 0xFFFFFFFF, 1091216, 5, 421802997);
F201::run(($l4 + 232) & 0xFFFFFFFF, $l15 + ($l14 * (-0.6)));
namespace\__storeI64($l4 + 3656, (namespace\__loadI64($l4 + 248)));
namespace\__storeI64($l4 + 3648, (namespace\__loadI64($l4 + 240)));
namespace\__storeI64($l4 + 3640, (namespace\__loadI64($l4 + 232)));
namespace\f184(($l4 + 3640) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 3656)) < 1))) { goto B1769; }
namespace\f64(($l4 + 3640) & 0xFFFFFFFF);
B1769:
namespace\f179(($l4 + 3808) & 0xFFFFFFFF, 1091639, 9, 421802997);
F201::run(($l4 + 208) & 0xFFFFFFFF, $l17);
namespace\__storeI64($l4 + 3480, (namespace\__loadI64($l4 + 224)));
namespace\__storeI64($l4 + 3472, (namespace\__loadI64($l4 + 216)));
namespace\__storeI64($l4 + 3464, (namespace\__loadI64($l4 + 208)));
namespace\f184(($l4 + 3464) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 3480)) < 1))) { goto B1784; }
namespace\f64(($l4 + 3464) & 0xFFFFFFFF);
B1784:
namespace\f179(($l4 + 3808) & 0xFFFFFFFF, 1091326, 10, 421802997);
F201::run(($l4 + 184) & 0xFFFFFFFF, $l14 * (1.2));
namespace\__storeI64($l4 + 3424, (namespace\__loadI64($l4 + 200)));
namespace\__storeI64($l4 + 3416, (namespace\__loadI64($l4 + 192)));
namespace\__storeI64($l4 + 3408, (namespace\__loadI64($l4 + 184)));
namespace\f184(($l4 + 3408) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 3424)) < 1))) { goto B1799; }
namespace\f64(($l4 + 3408) & 0xFFFFFFFF);
B1799:
namespace\f179(($l4 + 3808) & 0xFFFFFFFF, 1068960, 37, 421802997);
namespace\f180($l0, ($l4 + 3808) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 3824)) < 1))) { goto B1807; }
namespace\f64(($l4 + 3808) & 0xFFFFFFFF);
B1807:
F197::run($l0, ($l4 + 3864) & 0xFFFFFFFF, $l16, $l15, 1248104, ($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF, $l14, 1248464);
if ((((namespace\__loadI64($l4 + 3880)) < 1))) { goto B1814; }
namespace\f64(($l4 + 3864) & 0xFFFFFFFF);
B1814:
if ((($l8 === -1))) { goto B1657; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B1659:
if ((((namespace\__loadI328U($l4 + 4248)) >= 2))) { goto B1648; }
goto B1633;
B1658:
if ((((namespace\__loadI328U($l4 + 4248)) >= 2))) { goto B1648; }
goto B1633;
B1657:
namespace\f45(210901498, 186);
namespace\__trap();
B1648:
namespace\f171(($l4 + 4248) & 0xFFFFFFFF);
B1633:
if ((((namespace\__loadI328U($l4 + 2880)) < 2))) { goto B1841; }
namespace\f171(($l4 + 2880) & 0xFFFFFFFF);
B1841:
if ((((namespace\__loadI328U($l4 + 3072)) < 2))) { goto B41; }
B42:
namespace\f171(($l4 + 3072) & 0xFFFFFFFF);
B41:
$__bloodpdfEngineG0 = ($l4 + 4304) & 0xFFFFFFFF;
}
}
