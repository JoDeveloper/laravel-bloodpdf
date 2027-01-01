<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F215 {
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
namespace\f183(($l4 + 3072) & 0xFFFFFFFF, $l1, 1232472);
namespace\f183(($l4 + 3016) & 0xFFFFFFFF, $l1, 1247912);
$l5 = (namespace\__loadI328U($l4 + 3016));
$l6 = (namespace\__loadI328U($l4 + 3072));
if ((($l6 !== 5))) { goto B47; }
if (((($l5 & 255) !== 4))) { goto B47; }
if ((((F185::run(($l4 + 3016) & 0xFFFFFFFF)) === 0))) { goto B46; }
F194::run(($l4 + 2960) & 0xFFFFFFFF, ($l4 + 3016) & 0xFFFFFFFF, 0);
namespace\f183(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1248176);
namespace\__zero24($l4 + 4136);
$l5 = (namespace\__loadI328U($l4 + 4248));
if ((($l5 !== 4))) { goto B64; }
$l7 = (F185::run(($l4 + 4248) & 0xFFFFFFFF));
if ((($l7 === 0))) { goto B63; }
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 !== $l8))) { goto B76; }
$l5 = ($l4 + 4248) & 0xFFFFFFFF;
goto B44;
B76:
F194::run(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, $l8);
namespace\f190(($l4 + 896) & 0xFFFFFFFF, ($l4 + 4192) & 0xFFFFFFFF, 1098060, 0, 0, 0);
$l9 = (namespace\__loadI64($l4 + 912));
$l10 = (namespace\__loadI64($l4 + 904));
$l6 = (namespace\__loadI32($l4 + 900));
$l11 = (namespace\__loadI32($l4 + 896));
if ((((namespace\__loadI328U($l4 + 4192)) < 2))) { goto B92; }
namespace\f179(($l4 + 4192) & 0xFFFFFFFF);
B92:
$l5 = (namespace\f74(($l4 + 4136) & 0xFFFFFFFF, 24, 3790437133));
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
namespace\f179(($l4 + 4248) & 0xFFFFFFFF);
B62:
F2240::run(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 2960) & 0xFFFFFFFF);
$l5 = (($l4 + 3128) & 0xFFFFFFFF) | 4;
$l9 = (F185::run(($l4 + 4192) & 0xFFFFFFFF));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l8))) { goto B118; }
namespace\__storeI64($l5, 0);
namespace\__storeI64($l5 + 8, 0);
namespace\__storeI32($l5 + 16, 0);
namespace\__storeI32($l4 + 3128, 1098060);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
F186::run(($l4 + 3128) & 0xFFFFFFFF, $l8);
$l6 = (namespace\f74(($l4 + 4136) & 0xFFFFFFFF, 24, 3790437133));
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
namespace\f179(($l4 + 3016) & 0xFFFFFFFF);
B45:
if ((($l6 < 2))) { goto B41; }
goto B42;
B44:
namespace\f179($l5);
B43:
$l12 = (namespace\__loadI64($l4 + 4152));
$l13 = (namespace\__loadI32($l4 + 4136));
$l10 = (namespace\__loadI64($l4 + 4144));
if ((($l10 !== 0))) { goto B161; }
namespace\f325($l13, 0, $l12);
if ((((namespace\__loadI328U($l4 + 2960)) < 2))) { goto B167; }
namespace\f179(($l4 + 2960) & 0xFFFFFFFF);
B167:
namespace\f179(($l4 + 3016) & 0xFFFFFFFF);
goto B42;
B161:
F200::run(($l4 + 4248) & 0xFFFFFFFF, $l1, $l2, $l3);
$l14 = (namespace\__loadF64($l4 + 4248));
$l15 = (namespace\__loadF64($l4 + 4256));
$l16 = (namespace\__loadF64($l4 + 4264));
$l17 = (namespace\__loadF64($l4 + 4272));
$t39 = F198::run($l16, $l17);
$l18 = (F197::run(1.0, $t39 * (0.38)));
namespace\f183(($l4 + 2112) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1232904);
$l19 = (namespace\f196(($l4 + 2112) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l4 + 2112)) < 2))) { goto B191; }
namespace\f179(($l4 + 2112) & 0xFFFFFFFF);
B191:
$l17 = $l17 * (0.5);
$l16 = $l16 * (0.5);
namespace\f183(($l4 + 4136) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1245488);
$t44 = namespace\__loadI328U($l4 + 4144);
$l5 = (namespace\__loadI328U($l4 + 4136));
$l6 = (($l5 === 1)) ? $t44 : 2;
$l6 = ((int)((($l6 & 255) === 2))) | $l6;
$l19 = ($l19 + (-90.0)) * (3.141592653589793);
if ((($l5 < 2))) { goto B206; }
namespace\f179(($l4 + 4136) & 0xFFFFFFFF);
B206:
$l20 = $l15 + $l17;
$l21 = $l14 + $l16;
$l19 = namespace\__fdiv($l19, (180.0));
$l6 = $l6 ^ 1;
$l22 = 0;
$l23 = (F185::run(($l4 + 3016) & 0xFFFFFFFF));
$l15 = 0.0;
$l16 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === $l23))) { goto B220; }
F194::run(($l4 + 4080) & 0xFFFFFFFF, ($l4 + 3016) & 0xFFFFFFFF, $l22);
F2240::run(($l4 + 3968) & 0xFFFFFFFF, ($l4 + 4080) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4 + 4080)) < 2))) { goto B227; }
namespace\f179(($l4 + 4080) & 0xFFFFFFFF);
B227:
namespace\__copy($__bloodpdfEngineM, ($l4 + 4248) & 0xFFFFFFFF, ($l4 + 3968) & 0xFFFFFFFF, 56);
$l8 = 0;
$l7 = (F185::run(($l4 + 4248) & 0xFFFFFFFF));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ((($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l8))) { goto B241; }
F194::run(($l4 + 4024) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, $l8);
F218::run(($l4 + 3968) & 0xFFFFFFFF, ($l4 + 4024) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4 + 4024)) < 2))) { goto B248; }
namespace\f179(($l4 + 4024) & 0xFFFFFFFF);
B248:
namespace\__copy($__bloodpdfEngineM, ($l4 + 4192) & 0xFFFFFFFF, ($l4 + 3968) & 0xFFFFFFFF, 56);
$l5 = (namespace\__loadI328U($l4 + 4192));
if (($l5)) { goto B240; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B241:
if ((((namespace\__loadI328U($l4 + 4248)) < 2))) { goto B263; }
namespace\f179(($l4 + 4248) & 0xFFFFFFFF);
B263:
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
continue 2;
B240:
$l14 = (namespace\f196(($l4 + 4192) & 0xFFFFFFFF, 0.0));
if ((($l5 === 1))) { goto B274; }
namespace\f179(($l4 + 4192) & 0xFFFFFFFF);
B274:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l5 = $l6 & 1;
$l6 = 0;
$l16 = (F198::run(($l5) ? $l14 : $l16, $l14));
$l15 = (F197::run(($l5) ? $l14 : $l15, $l14));
continue 1;
}
break;
}
B220:
F199::run(($l4 + 872) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, $l16, $l15);
$l24 = (namespace\__loadF64($l4 + 888));
$l25 = (namespace\__loadF64($l4 + 880));
$l26 = (namespace\__loadF64($l4 + 872));
namespace\f183(($l4 + 2056) & 0xFFFFFFFF, ($l4 + 2960) & 0xFFFFFFFF, 1246832);
if ((((namespace\__loadI328U($l4 + 2960)) < 2))) { goto B299; }
namespace\f179(($l4 + 2960) & 0xFFFFFFFF);
B299:
$l6 = 0;
namespace\f190(($l4 + 848) & 0xFFFFFFFF, ($l4 + 2056) & 0xFFFFFFFF, 1054251, 0, 5, 0);
$l8 = (namespace\__loadI64($l4 + 864));
$l9 = (namespace\__loadI64($l4 + 856));
$l11 = (namespace\__loadI32($l4 + 852));
$l5 = (namespace\__loadI32($l4 + 848));
if ((((namespace\__loadI328U($l4 + 2056)) < 2))) { goto B315; }
namespace\f179(($l4 + 2056) & 0xFFFFFFFF);
B315:
namespace\__storeI32($l4 + 2940, $l11);
namespace\__storeI32($l4 + 2936, $l5);
namespace\__storeI64($l4 + 2952, $l8);
namespace\__storeI64($l4 + 2944, $l9);
$l11 = (int)(($l8 < -6917529027641081856));
if ((((($l11) ? (((($l8 >> 56) & 255)) & 31) : $l9) !== 5))) { goto B325; }
$l6 = (int)(((namespace\f21(($l11) ? (($l4 + 2936) & 0xFFFFFFFF) : $l5, 1054251, 5)) === 0));
B325:
if ((($l8 < 1))) { goto B332; }
namespace\f64(($l4 + 2936) & 0xFFFFFFFF);
B332:
$l27 = (int)(($l25 <= $l26));
if ((($l27 === 0))) { goto B338; }
$l16 = namespace\__u64tof($l10);
goto B337;
B338:
namespace\f183(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1248080);
namespace\f183(($l4 + 4024) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246952);
$t78 = namespace\__loadI328U($l4 + 4032);
$l5 = (namespace\__loadI328U($l4 + 4024));
$l11 = (($l5 === 1)) ? $t78 : 2;
$l28 = ((int)((($l11 & 255) === 2))) | $l11;
if ((($l5 < 2))) { goto B352; }
namespace\f179(($l4 + 4024) & 0xFFFFFFFF);
B352:
$l11 = 0;
if (((($l28 & 1) === 0))) { goto B358; }
namespace\f183(($l4 + 3968) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1246952);
$t82 = namespace\__loadI328U($l4 + 3976);
$l5 = (namespace\__loadI328U($l4 + 3968));
$l11 = (($l5 === 1)) ? $t82 : 2;
$l11 = ((int)((($l11 & 255) === 2))) | $l11;
if ((($l5 < 2))) { goto B358; }
namespace\f179(($l4 + 3968) & 0xFFFFFFFF);
B358:
namespace\f183(($l4 + 3864) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1233096);
$l5 = (namespace\__loadI328U($l4 + 3872));
$l28 = (namespace\__loadI328U($l4 + 3864));
if ((($l28 < 2))) { goto B374; }
namespace\f179(($l4 + 3864) & 0xFFFFFFFF);
B374:
$l28 = (int)(($l28 === 1));
namespace\f183(($l4 + 3808) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1247048);
namespace\f183(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF, 1245968);
if ((((namespace\__loadI328U($l4 + 3808)) < 2))) { goto B384; }
namespace\f179(($l4 + 3808) & 0xFFFFFFFF);
B384:
$l5 = ($l28) ? $l5 : 2;
namespace\f190(($l4 + 824) & 0xFFFFFFFF, ($l4 + 4192) & 0xFFFFFFFF, 1060546, 0, 7, 0);
namespace\__storeI64($l4 + 3960, (namespace\__loadI64($l4 + 840)));
namespace\__storeI64($l4 + 3952, (namespace\__loadI64($l4 + 832)));
namespace\__storeI64($l4 + 3944, (namespace\__loadI64($l4 + 824)));
if ((((namespace\__loadI328U($l4 + 4192)) < 2))) { goto B398; }
namespace\f179(($l4 + 4192) & 0xFFFFFFFF);
B398:
$l28 = $l5 & 255;
namespace\f183(($l4 + 3752) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1247048);
if ((((namespace\__loadI328U($l4 + 4248)) < 2))) { goto B406; }
namespace\f179(($l4 + 4248) & 0xFFFFFFFF);
B406:
$l29 = $l6 ^ 1;
$l28 = (int)(($l28 === 2));
namespace\f183(($l4 + 3696) & 0xFFFFFFFF, ($l4 + 3752) & 0xFFFFFFFF, 1247696);
if ((((namespace\__loadI328U($l4 + 3752)) < 2))) { goto B415; }
namespace\f179(($l4 + 3752) & 0xFFFFFFFF);
B415:
$l5 = ($l28) ? $l29 : $l5;
$l30 = (namespace\f196(($l4 + 3696) & 0xFFFFFFFF, 1.0));
if ((((namespace\__loadI328U($l4 + 3696)) < 2))) { goto B424; }
namespace\f179(($l4 + 3696) & 0xFFFFFFFF);
B424:
$l17 = $l25 + ($l24 * (0.01));
$l31 = $l25 - $l26;
$l22 = namespace\__sat_u64((F197::run(1.0, \ceil((namespace\__fdiv($l31, $l24))))));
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
namespace\f183(($l4 + 3640) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246040);
$l5 = (namespace\__loadI328U($l4 + 3640));
$t108 = namespace\__loadI328U($l4 + 3648);
$l11 = ((int)(($l5 === 1))) & $t108;
if ((($l5 < 2))) { goto B459; }
namespace\f179(($l4 + 3640) & 0xFFFFFFFF);
B459:
$l14 = namespace\__fdiv((($l11) ? ($l25 - $l14) : ($l14 - $l26)), $l31);
$l15 = $l18 * ((($l14 < (0.0))) ? (0.0) : ((($l14 > (1.0))) ? (1.0) : $l14));
if ((($l28 | (((int)(($l15 > (0.0)))) ^ 4294967295)) & 1)) { goto B464; }
if ((($l29 === 0))) { goto B470; }
namespace\f188($l0, 1232856);
F209::run(($l4 + 640) & 0xFFFFFFFF, $l21);
$l8 = (namespace\__loadI64($l4 + 656));
namespace\__storeI64($l4 + 3632, $l8);
namespace\__storeI64($l4 + 3624, (namespace\__loadI64($l4 + 648)));
namespace\__storeI64($l4 + 3616, (namespace\__loadI64($l4 + 640)));
namespace\f188($l0, ($l4 + 3616) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B483; }
namespace\f64(($l4 + 3616) & 0xFFFFFFFF);
B483:
namespace\f188($l0, 1232544);
F209::run(($l4 + 616) & 0xFFFFFFFF, $l20);
$l8 = (namespace\__loadI64($l4 + 632));
namespace\__storeI64($l4 + 3608, $l8);
namespace\__storeI64($l4 + 3600, (namespace\__loadI64($l4 + 624)));
namespace\__storeI64($l4 + 3592, (namespace\__loadI64($l4 + 616)));
namespace\f188($l0, ($l4 + 3592) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B498; }
namespace\f64(($l4 + 3592) & 0xFFFFFFFF);
B498:
namespace\f188($l0, 1232568);
F209::run(($l4 + 592) & 0xFFFFFFFF, $l15);
$l8 = (namespace\__loadI64($l4 + 608));
namespace\__storeI64($l4 + 3584, $l8);
namespace\__storeI64($l4 + 3576, (namespace\__loadI64($l4 + 600)));
namespace\__storeI64($l4 + 3568, (namespace\__loadI64($l4 + 592)));
namespace\f188($l0, ($l4 + 3568) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B513; }
namespace\f64(($l4 + 3568) & 0xFFFFFFFF);
B513:
namespace\f188($l0, 1232664);
F191::run(($l4 + 568) & 0xFFFFFFFF, ($l4 + 3944) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l4 + 584));
namespace\__storeI64($l4 + 3560, $l8);
namespace\__storeI64($l4 + 3552, (namespace\__loadI64($l4 + 576)));
namespace\__storeI64($l4 + 3544, (namespace\__loadI64($l4 + 568)));
namespace\f188($l0, ($l4 + 3544) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B528; }
namespace\f64(($l4 + 3544) & 0xFFFFFFFF);
B528:
namespace\f188($l0, 1232880);
F209::run(($l4 + 544) & 0xFFFFFFFF, $l30);
$l8 = (namespace\__loadI64($l4 + 560));
namespace\__storeI64($l4 + 3536, $l8);
namespace\__storeI64($l4 + 3528, (namespace\__loadI64($l4 + 552)));
namespace\__storeI64($l4 + 3520, (namespace\__loadI64($l4 + 544)));
namespace\f188($l0, ($l4 + 3520) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B469; }
namespace\f64(($l4 + 3520) & 0xFFFFFFFF);
goto B469;
B470:
namespace\f188($l0, 1232784);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l8))) { goto B550; }
F2241::run(($l4 + 808) & 0xFFFFFFFF, $l21, $l20, $l15, $l19 + (namespace\__fdiv(((namespace\__u64tof($l8)) * (6.283185307179586)), $l16)));
$l14 = (namespace\__loadF64($l4 + 816));
$t134 = namespace\__loadF64($l4 + 808);
F209::run(($l4 + 784) & 0xFFFFFFFF, $t134);
$l9 = (namespace\__loadI64($l4 + 800));
namespace\__storeI64($l4 + 4152, $l9);
namespace\__storeI64($l4 + 4144, (namespace\__loadI64($l4 + 792)));
namespace\__storeI64($l4 + 4136, (namespace\__loadI64($l4 + 784)));
namespace\f188($l0, ($l4 + 4136) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B568; }
namespace\f64(($l4 + 4136) & 0xFFFFFFFF);
B568:
namespace\f99($l0, 44);
F209::run(($l4 + 760) & 0xFFFFFFFF, $l14);
$l9 = (namespace\__loadI64($l4 + 776));
namespace\__storeI64($l4 + 4096, $l9);
namespace\__storeI64($l4 + 4088, (namespace\__loadI64($l4 + 768)));
namespace\__storeI64($l4 + 4080, (namespace\__loadI64($l4 + 760)));
namespace\f188($l0, ($l4 + 4080) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B583; }
namespace\f64(($l4 + 4080) & 0xFFFFFFFF);
B583:
namespace\f99($l0, 32);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B550:
namespace\f188($l0, 1232952);
F191::run(($l4 + 736) & 0xFFFFFFFF, 1232760);
$l8 = (namespace\__loadI64($l4 + 752));
namespace\__storeI64($l4 + 3480, $l8);
namespace\__storeI64($l4 + 3472, (namespace\__loadI64($l4 + 744)));
namespace\__storeI64($l4 + 3464, (namespace\__loadI64($l4 + 736)));
namespace\f188($l0, ($l4 + 3464) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B603; }
namespace\f64(($l4 + 3464) & 0xFFFFFFFF);
B603:
namespace\f188($l0, 1233000);
F209::run(($l4 + 712) & 0xFFFFFFFF, 0.0);
$l8 = (namespace\__loadI64($l4 + 728));
namespace\__storeI64($l4 + 3424, $l8);
namespace\__storeI64($l4 + 3416, (namespace\__loadI64($l4 + 720)));
namespace\__storeI64($l4 + 3408, (namespace\__loadI64($l4 + 712)));
namespace\f188($l0, ($l4 + 3408) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B618; }
namespace\f64(($l4 + 3408) & 0xFFFFFFFF);
B618:
namespace\f188($l0, 1232616);
F191::run(($l4 + 688) & 0xFFFFFFFF, ($l4 + 3944) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l4 + 704));
namespace\__storeI64($l4 + 3368, $l8);
namespace\__storeI64($l4 + 3360, (namespace\__loadI64($l4 + 696)));
namespace\__storeI64($l4 + 3352, (namespace\__loadI64($l4 + 688)));
namespace\f188($l0, ($l4 + 3352) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B633; }
namespace\f64(($l4 + 3352) & 0xFFFFFFFF);
B633:
namespace\f188($l0, 1232880);
F209::run(($l4 + 664) & 0xFFFFFFFF, $l30);
$l8 = (namespace\__loadI64($l4 + 680));
namespace\__storeI64($l4 + 3312, $l8);
namespace\__storeI64($l4 + 3304, (namespace\__loadI64($l4 + 672)));
namespace\__storeI64($l4 + 3296, (namespace\__loadI64($l4 + 664)));
namespace\f188($l0, ($l4 + 3296) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B469; }
namespace\f64(($l4 + 3296) & 0xFFFFFFFF);
B469:
namespace\f188($l0, 1232832);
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
namespace\f183(($l4 + 4136) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246688);
namespace\f183(($l4 + 3464) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246952);
$t166 = namespace\__loadI328U($l4 + 3472);
$l5 = (namespace\__loadI328U($l4 + 3464));
$l11 = (($l5 === 1)) ? $t166 : 2;
$l11 = ((int)((($l11 & 255) === 2))) | $l11;
if ((($l5 < 2))) { goto B685; }
namespace\f179(($l4 + 3464) & 0xFFFFFFFF);
B685:
if (((($l11 & 1) === 0))) { goto B692; }
namespace\f183(($l4 + 3408) & 0xFFFFFFFF, ($l4 + 4136) & 0xFFFFFFFF, 1246952);
$t170 = namespace\__loadI328U($l4 + 3416);
$l5 = (namespace\__loadI328U($l4 + 3408));
$l11 = (($l5 === 1)) ? $t170 : 2;
$l11 = ((($l11 & 255) === 2)) ? $l6 : $l11;
if ((($l5 < 2))) { goto B701; }
namespace\f179(($l4 + 3408) & 0xFFFFFFFF);
B701:
if (((($l11 & 1) === 0))) { goto B691; }
namespace\f183(($l4 + 4080) & 0xFFFFFFFF, ($l4 + 4136) & 0xFFFFFFFF, 1247048);
if ((((namespace\__loadI328U($l4 + 4136)) < 2))) { goto B709; }
namespace\f179(($l4 + 4136) & 0xFFFFFFFF);
B709:
namespace\f183(($l4 + 3352) & 0xFFFFFFFF, ($l4 + 4080) & 0xFFFFFFFF, 1245968);
namespace\f190(($l4 + 520) & 0xFFFFFFFF, ($l4 + 3352) & 0xFFFFFFFF, 1088613, 0, 7, 0);
namespace\__storeI64($l4 + 3936, (namespace\__loadI64($l4 + 536)));
namespace\__storeI64($l4 + 3928, (namespace\__loadI64($l4 + 528)));
namespace\__storeI64($l4 + 3920, (namespace\__loadI64($l4 + 520)));
if ((((namespace\__loadI328U($l4 + 3352)) < 2))) { goto B723; }
namespace\f179(($l4 + 3352) & 0xFFFFFFFF);
B723:
namespace\f183(($l4 + 3296) & 0xFFFFFFFF, ($l4 + 4080) & 0xFFFFFFFF, 1247696);
if ((((namespace\__loadI328U($l4 + 4080)) < 2))) { goto B730; }
namespace\f179(($l4 + 4080) & 0xFFFFFFFF);
B730:
$l17 = (namespace\f196(($l4 + 3296) & 0xFFFFFFFF, 1.0));
if ((((namespace\__loadI328U($l4 + 3296)) < 2))) { goto B738; }
namespace\f179(($l4 + 3296) & 0xFFFFFFFF);
B738:
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l8))) { goto B690; }
F2241::run(($l4 + 504) & 0xFFFFFFFF, $l21, $l20, $l18, $l19 + (namespace\__fdiv(((namespace\__u64tof($l8)) * (6.283185307179586)), $l16)));
$l14 = (namespace\__loadF64($l4 + 512));
$l15 = (namespace\__loadF64($l4 + 504));
namespace\f188($l0, 1233072);
F209::run(($l4 + 480) & 0xFFFFFFFF, $l21);
$l9 = (namespace\__loadI64($l4 + 496));
namespace\__storeI64($l4 + 3288, $l9);
namespace\__storeI64($l4 + 3280, (namespace\__loadI64($l4 + 488)));
namespace\__storeI64($l4 + 3272, (namespace\__loadI64($l4 + 480)));
namespace\f188($l0, ($l4 + 3272) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B764; }
namespace\f64(($l4 + 3272) & 0xFFFFFFFF);
B764:
namespace\f188($l0, 1232592);
F209::run(($l4 + 456) & 0xFFFFFFFF, $l20);
$l9 = (namespace\__loadI64($l4 + 472));
namespace\__storeI64($l4 + 3264, $l9);
namespace\__storeI64($l4 + 3256, (namespace\__loadI64($l4 + 464)));
namespace\__storeI64($l4 + 3248, (namespace\__loadI64($l4 + 456)));
namespace\f188($l0, ($l4 + 3248) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B779; }
namespace\f64(($l4 + 3248) & 0xFFFFFFFF);
B779:
namespace\f188($l0, 1232976);
F209::run(($l4 + 432) & 0xFFFFFFFF, $l15);
$l9 = (namespace\__loadI64($l4 + 448));
namespace\__storeI64($l4 + 3240, $l9);
namespace\__storeI64($l4 + 3232, (namespace\__loadI64($l4 + 440)));
namespace\__storeI64($l4 + 3224, (namespace\__loadI64($l4 + 432)));
namespace\f188($l0, ($l4 + 3224) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B794; }
namespace\f64(($l4 + 3224) & 0xFFFFFFFF);
B794:
namespace\f188($l0, 1232640);
F209::run(($l4 + 408) & 0xFFFFFFFF, $l14);
$l9 = (namespace\__loadI64($l4 + 424));
namespace\__storeI64($l4 + 3216, $l9);
namespace\__storeI64($l4 + 3208, (namespace\__loadI64($l4 + 416)));
namespace\__storeI64($l4 + 3200, (namespace\__loadI64($l4 + 408)));
namespace\f188($l0, ($l4 + 3200) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B809; }
namespace\f64(($l4 + 3200) & 0xFFFFFFFF);
B809:
namespace\f188($l0, 1232616);
F191::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 3920) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l4 + 400));
namespace\__storeI64($l4 + 3192, $l9);
namespace\__storeI64($l4 + 3184, (namespace\__loadI64($l4 + 392)));
namespace\__storeI64($l4 + 3176, (namespace\__loadI64($l4 + 384)));
namespace\f188($l0, ($l4 + 3176) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B824; }
namespace\f64(($l4 + 3176) & 0xFFFFFFFF);
B824:
namespace\f188($l0, 1232880);
F209::run(($l4 + 360) & 0xFFFFFFFF, $l17);
$l9 = (namespace\__loadI64($l4 + 376));
namespace\__storeI64($l4 + 3168, $l9);
namespace\__storeI64($l4 + 3160, (namespace\__loadI64($l4 + 368)));
namespace\__storeI64($l4 + 3152, (namespace\__loadI64($l4 + 360)));
namespace\f188($l0, ($l4 + 3152) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B839; }
namespace\f64(($l4 + 3152) & 0xFFFFFFFF);
B839:
namespace\f188($l0, 1232832);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B692:
if ((((namespace\__loadI328U($l4 + 4136)) < 2))) { goto B337; }
namespace\f179(($l4 + 4136) & 0xFFFFFFFF);
goto B337;
B691:
if ((((namespace\__loadI328U($l4 + 4136)) < 2))) { goto B337; }
namespace\f179(($l4 + 4136) & 0xFFFFFFFF);
goto B337;
B690:
if ((((namespace\__loadI64($l4 + 3936)) < 1))) { goto B337; }
namespace\f64(($l4 + 3920) & 0xFFFFFFFF);
B337:
namespace\f183(($l4 + 2880) & 0xFFFFFFFF, $l1, 1246184);
namespace\f183(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1232928);
namespace\f183(($l4 + 2000) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246952);
$t219 = namespace\__loadI328U($l4 + 2008);
$l5 = (namespace\__loadI328U($l4 + 2000));
$l11 = (($l5 === 1)) ? $t219 : 2;
$l11 = ((int)((($l11 & 255) === 2))) | $l11;
if ((($l5 < 2))) { goto B874; }
namespace\f179(($l4 + 2000) & 0xFFFFFFFF);
B874:
$l17 = namespace\__fdiv((6.283185307179586), $l16);
if (((($l11 & 1) === 0))) { goto B883; }
namespace\f183(($l4 + 1944) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, 1246952);
$t223 = namespace\__loadI328U($l4 + 1952);
$l5 = (namespace\__loadI328U($l4 + 1944));
$l11 = (($l5 === 1)) ? $t223 : 2;
$l11 = ((($l11 & 255) === 2)) ? $l6 : $l11;
if ((($l5 < 2))) { goto B892; }
namespace\f179(($l4 + 1944) & 0xFFFFFFFF);
B892:
if (((($l11 & 1) === 0))) { goto B882; }
namespace\f183(($l4 + 1888) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, 1245848);
$l14 = (namespace\f196(($l4 + 1888) & 0xFFFFFFFF, 10.0));
if ((((namespace\__loadI328U($l4 + 1888)) < 2))) { goto B902; }
namespace\f179(($l4 + 1888) & 0xFFFFFFFF);
B902:
$l32 = $l18 + $l14;
$l5 = $l13;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l8))) { goto B911; }
$l31 = $l19 + ($l17 * (namespace\__u64tof($l8)));
F2241::run(($l4 + 344) & 0xFFFFFFFF, $l21, $l20, $l32, $l31);
$l9 = (namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF)));
$t232 = namespace\__loadI64((($l5 + 8) & 0xFFFFFFFF));
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t232) === 0))) { goto B918; }
$l15 = (namespace\__loadF64($l4 + 352));
$l16 = (namespace\__loadF64($l4 + 344));
namespace\f183(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, 1246544);
namespace\f183(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF, 1246544);
$l14 = (namespace\f196(($l4 + 4248) & 0xFFFFFFFF, 11.0));
if ((((namespace\__loadI328U($l4 + 4248)) < 2))) { goto B932; }
namespace\f179(($l4 + 4248) & 0xFFFFFFFF);
B932:
$l14 = (namespace\f196(($l4 + 4192) & 0xFFFFFFFF, $l14));
if ((((namespace\__loadI328U($l4 + 4192)) < 2))) { goto B940; }
namespace\f179(($l4 + 4192) & 0xFFFFFFFF);
B940:
$l30 = $l3 + ($l14 * (-0.35));
$l15 = (($l15 < $l14)) ? $l14 : ((($l15 > $l30)) ? $l30 : $l15);
$l30 = $l14 * (0.5);
$l33 = $l30 + (2.0);
$l30 = ($l2 - $l30) + (-2.0);
$l16 = (($l16 < $l33)) ? $l33 : ((($l16 > $l30)) ? $l30 : $l16);
if (((((int)(((F219::run($l31)) > (0.25)))) === 0))) { goto B953; }
$l9 = 5;
$l11 = 1050812;
goto B952;
B953:
$l11 = (int)(((F219::run($l31)) < (-0.25)));
$l9 = ($l11) ? 3 : 6;
$l11 = ($l11) ? 1059698 : 1058842;
B952:
namespace\__store24($l4 + 4136, 0, $l9, $l11);
F205::run($l0, $l5, $l16, $l15, ($l4 + 4136) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF, $l14, 1248224);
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
namespace\f179(($l4 + 2824) & 0xFFFFFFFF);
B880:
namespace\f325($l13, $l10, $l12);
namespace\f183(($l4 + 1832) & 0xFFFFFFFF, $l1, 1245416);
F193::run($l0, ($l4 + 1832) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4 + 1832)) < 2))) { goto B996; }
namespace\f179(($l4 + 1832) & 0xFFFFFFFF);
B996:
namespace\f183(($l4 + 1776) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246040);
$l5 = (namespace\__loadI328U($l4 + 1776));
$l11 = (int)(($l5 === 1));
$l28 = (namespace\__loadI328U($l4 + 1784));
if ((($l5 < 2))) { goto B1008; }
namespace\f179(($l4 + 1776) & 0xFFFFFFFF);
B1008:
$l11 = $l11 & $l28;
$l34 = $l17 * (0.5);
$l31 = $l25 - $l26;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t256 = F185::run(($l4 + 3016) & 0xFFFFFFFF);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t256 ^ \PHP_INT_MIN)))) { goto B1017; }
F194::run(($l4 + 2768) & 0xFFFFFFFF, ($l4 + 3016) & 0xFFFFFFFF, $l23);
F2240::run(($l4 + 2712) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF);
namespace\f183(($l4 + 2656) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1246064);
namespace\f183(($l4 + 2600) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1247048);
namespace\f183(($l4 + 2544) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1245200);
namespace\f183(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2656) & 0xFFFFFFFF, 1245968);
namespace\f183(($l4 + 1720) & 0xFFFFFFFF, ($l4 + 2600) & 0xFFFFFFFF, 1245968);
F208::run(($l4 + 160) & 0xFFFFFFFF, $l1, $l23);
$t258 = namespace\__loadI32($l4 + 160);
$t259 = namespace\__loadI32($l4 + 164);
$t260 = namespace\__loadI64($l4 + 168);
$t261 = namespace\__loadI64($l4 + 176);
namespace\f190(($l4 + 136) & 0xFFFFFFFF, ($l4 + 1720) & 0xFFFFFFFF, $t258, $t259, $t260, $t261);
$l8 = (namespace\__loadI64($l4 + 152));
$l9 = (namespace\__loadI64($l4 + 144));
$l5 = (namespace\__loadI32($l4 + 140));
$l28 = (namespace\__loadI32($l4 + 136));
if ((((namespace\__loadI328U($l4 + 1720)) < 2))) { goto B1044; }
namespace\f179(($l4 + 1720) & 0xFFFFFFFF);
B1044:
namespace\__copy($__bloodpdfEngineM, ($l4 + 1664) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 56);
namespace\f190(($l4 + 112) & 0xFFFFFFFF, ($l4 + 1664) & 0xFFFFFFFF, $l28, $l5, $l9, $l8);
$l12 = (namespace\__loadI64($l4 + 128));
$l8 = (namespace\__loadI64($l4 + 120));
$l5 = (namespace\__loadI32($l4 + 116));
$l28 = (namespace\__loadI32($l4 + 112));
if ((((namespace\__loadI328U($l4 + 1664)) < 2))) { goto B1060; }
namespace\f179(($l4 + 1664) & 0xFFFFFFFF);
B1060:
namespace\__storeI64($l4 + 2536, $l12);
namespace\__storeI64($l4 + 2528, $l8);
namespace\__storeI32($l4 + 2524, $l5);
namespace\__storeI32($l4 + 2520, $l28);
namespace\f183(($l4 + 1608) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1246784);
namespace\f190(($l4 + 88) & 0xFFFFFFFF, ($l4 + 1608) & 0xFFFFFFFF, 1058849, 0, 6, 0);
$l35 = (namespace\__loadI64($l4 + 104));
$l8 = (namespace\__loadI64($l4 + 96));
$l5 = (namespace\__loadI32($l4 + 92));
$l28 = (namespace\__loadI32($l4 + 88));
if ((((namespace\__loadI328U($l4 + 1608)) < 2))) { goto B1080; }
namespace\f179(($l4 + 1608) & 0xFFFFFFFF);
B1080:
namespace\__storeI64($l4 + 2512, $l35);
namespace\__storeI64($l4 + 2504, $l8);
namespace\__storeI32($l4 + 2500, $l5);
namespace\__storeI32($l4 + 2496, $l28);
namespace\f183(($l4 + 1552) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1246520);
$l30 = (namespace\f196(($l4 + 1552) & 0xFFFFFFFF, 6.0));
if ((((namespace\__loadI328U($l4 + 1552)) < 2))) { goto B1093; }
namespace\f179(($l4 + 1552) & 0xFFFFFFFF);
B1093:
namespace\f183(($l4 + 1496) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1245272);
$l33 = (namespace\f196(($l4 + 1496) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l4 + 1496)) < 2))) { goto B1102; }
namespace\f179(($l4 + 1496) & 0xFFFFFFFF);
B1102:
namespace\f183(($l4 + 1440) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1247672);
$t286 = namespace\__loadI328U($l4 + 1448);
$l28 = (namespace\__loadI328U($l4 + 1440));
$l5 = (($l28 === 1)) ? $t286 : 2;
if ((($l28 < 2))) { goto B1113; }
namespace\f179(($l4 + 1440) & 0xFFFFFFFF);
B1113:
$l28 = $l5 & 255;
namespace\f183(($l4 + 1384) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1245560);
$l13 = (namespace\__loadI328U($l4 + 1384));
$l29 = (int)(($l13 === 1));
$l36 = (namespace\__loadI328U($l4 + 1392));
if ((($l13 < 2))) { goto B1125; }
namespace\f179(($l4 + 1384) & 0xFFFFFFFF);
B1125:
$l28 = (int)(($l28 === 2));
$l13 = $l29 & $l36;
namespace\f183(($l4 + 2440) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1247552);
$t292 = namespace\__loadI328U($l4 + 2448);
$l29 = (namespace\__loadI328U($l4 + 2440));
$l32 = (namespace\f196(($l4 + 2440) & 0xFFFFFFFF, (($l29 === 1)) ? (($t292 & 1) ? (0.5) : (0.0)) : (0.0)));
if ((($l29 < 2))) { goto B1138; }
namespace\f179(($l4 + 2440) & 0xFFFFFFFF);
B1138:
$l29 = $l28 | $l5;
$l8 = 0;
namespace\__zero24($l4 + 2416);
namespace\f183(($l4 + 2360) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1235336);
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
F194::run(($l4 + 1328) & 0xFFFFFFFF, ($l4 + 2712) & 0xFFFFFFFF, $l9);
F218::run(($l4 + 1272) & 0xFFFFFFFF, ($l4 + 1328) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4 + 1328)) < 2))) { goto B1168; }
namespace\f179(($l4 + 1328) & 0xFFFFFFFF);
B1168:
$l5 = (namespace\__loadI328U($l4 + 1272));
if ((($l5 < 2))) { goto B1174; }
namespace\f179(($l4 + 1272) & 0xFFFFFFFF);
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
F194::run(($l4 + 2280) & 0xFFFFFFFF, ($l4 + 2712) & 0xFFFFFFFF, $l7);
F218::run(($l4 + 2224) & 0xFFFFFFFF, ($l4 + 2280) & 0xFFFFFFFF);
$l5 = (namespace\__loadI328U($l4 + 2224));
if (($l5)) { goto B1194; }
if ((((namespace\__loadI328U($l4 + 2280)) < 2))) { goto B1205; }
namespace\f179(($l4 + 2280) & 0xFFFFFFFF);
B1205:
if ((($l28 === 0))) { goto B1193; }
$t309 = namespace\__loadI32($l4 + 2336);
$l7 = (namespace\__loadI64($l4 + 2344));
F2242::run($l0, $t309, $l7, 0, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF, ($l4 + 2544) & 0xFFFFFFFF, $l32);
if ((($l7 === 0))) { goto B1193; }
namespace\__storeI64($l4 + 2344, 0);
goto B1193;
B1195:
if ((((namespace\__loadI328U($l4 + 2360)) < 2))) { goto B1222; }
namespace\f179(($l4 + 2360) & 0xFFFFFFFF);
B1222:
if ((($l35 < 1))) { goto B1228; }
namespace\f64(($l4 + 2496) & 0xFFFFFFFF);
B1228:
if ((((namespace\__loadI328U($l4 + 2656)) < 2))) { goto B1233; }
namespace\f179(($l4 + 2656) & 0xFFFFFFFF);
B1233:
if ((((namespace\__loadI328U($l4 + 2712)) < 2))) { goto B1239; }
namespace\f179(($l4 + 2712) & 0xFFFFFFFF);
B1239:
if ((((namespace\__loadI328U($l4 + 2768)) >= 2))) { goto B1189; }
goto B1188;
B1194:
$l14 = (namespace\f196(($l4 + 2224) & 0xFFFFFFFF, 0.0));
if ((($l5 === 1))) { goto B1252; }
namespace\f179(($l4 + 2224) & 0xFFFFFFFF);
B1252:
namespace\f183(($l4 + 1216) & 0xFFFFFFFF, ($l4 + 2280) & 0xFFFFFFFF, 1246064);
$l14 = namespace\__fdiv((($l11) ? ($l25 - $l14) : ($l14 - $l26)), $l31);
$l15 = (($l14 > (1.0))) ? (1.0) : $l14;
$l5 = (int)(($l14 < (0.0)));
$l16 = $l17 * (namespace\__u64tof($l7));
F211::run(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2656) & 0xFFFFFFFF, ($l4 + 1216) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4 + 1216)) < 2))) { goto B1263; }
namespace\f179(($l4 + 1216) & 0xFFFFFFFF);
B1263:
$l14 = ($l5) ? (0.0) : $l15;
$l15 = $l19 + $l16;
namespace\__copy($__bloodpdfEngineM, ($l4 + 2168) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 56);
if ((($l6 === 0))) { goto B1277; }
$l2 = $l18 * $l14;
F2241::run(($l4 + 24) & 0xFFFFFFFF, $l21, $l20, $l2, $l15);
$l14 = (namespace\__loadF64($l4 + 32));
$l16 = (namespace\__loadF64($l4 + 24));
namespace\f183(($l4 + 1160) & 0xFFFFFFFF, ($l4 + 2280) & 0xFFFFFFFF, 1246520);
$l3 = (namespace\f196(($l4 + 1160) & 0xFFFFFFFF, $l30));
if ((((namespace\__loadI328U($l4 + 1160)) < 2))) { goto B1289; }
namespace\f179(($l4 + 1160) & 0xFFFFFFFF);
B1289:
F212::run(($l4 + 2416) & 0xFFFFFFFF, $l16, $l14, $l3, ($l4 + 2496) & 0xFFFFFFFF, $l33, ($l4 + 2168) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4 + 2168)) < 2))) { goto B1296; }
namespace\f179(($l4 + 2168) & 0xFFFFFFFF);
B1296:
if ((((namespace\__loadI328U($l4 + 2360)) !== 4))) { goto B1276; }
$t335 = F185::run(($l4 + 2360) & 0xFFFFFFFF);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t335 ^ \PHP_INT_MIN)))) { goto B1275; }
namespace\f183(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2280) & 0xFFFFFFFF, 1246520);
if ((((namespace\__loadI328U($l4 + 2280)) < 2))) { goto B1309; }
namespace\f179(($l4 + 2280) & 0xFFFFFFFF);
B1309:
namespace\__copy($__bloodpdfEngineM, ($l4 + 1104) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 56);
$l3 = (namespace\f196(($l4 + 1104) & 0xFFFFFFFF, $l30));
if ((((namespace\__loadI328U($l4 + 1104)) < 2))) { goto B1318; }
namespace\f179(($l4 + 1104) & 0xFFFFFFFF);
B1318:
F194::run(($l4 + 1048) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, $l7);
namespace\f190($l4, ($l4 + 1048) & 0xFFFFFFFF, 1098060, 0, 0, 0);
$l3 = $l3 * (0.5);
$l7 = (namespace\__loadI64($l4 + 16));
$l22 = (namespace\__loadI64($l4 + 8));
$l5 = (namespace\__loadI32($l4 + 4));
$l13 = (namespace\__loadI32($l4));
if ((((namespace\__loadI328U($l4 + 1048)) < 2))) { goto B1335; }
namespace\f179(($l4 + 1048) & 0xFFFFFFFF);
B1335:
namespace\__storeI64($l4 + 1040, $l7);
namespace\__storeI64($l4 + 1032, $l22);
namespace\__storeI32($l4 + 1028, $l5);
namespace\__storeI32($l4 + 1024, $l13);
F227::run(($l4 + 2416) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, ($l4 + 1024) & 0xFFFFFFFF, $l21, $l20, $l15, $l2 - $l3, $l2 + $l3, ($l4 + 2880) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1040)) < 1))) { goto B1274; }
namespace\f64(($l4 + 1024) & 0xFFFFFFFF);
goto B1274;
B1277:
if ((((namespace\__loadI328U($l4 + 2280)) < 2))) { goto B1352; }
namespace\f179(($l4 + 2280) & 0xFFFFFFFF);
B1352:
if (((((int)(($l14 > (0.0)))) === 0))) { goto B1273; }
namespace\f188($l0, 1235528);
$l14 = $l18 * $l14;
F221::run($l0, $l21, $l20, 0.0, $l14, $l15, $l17 + $l15, 1);
namespace\f188($l0, 1235912);
F208::run(($l4 + 64) & 0xFFFFFFFF, $l1, $l7);
$l22 = (namespace\__loadI64($l4 + 80));
namespace\__storeI64($l4 + 1016, $l22);
namespace\__storeI64($l4 + 1008, (namespace\__loadI64($l4 + 72)));
namespace\__storeI64($l4 + 1000, (namespace\__loadI64($l4 + 64)));
F2238::run($l0, ($l4 + 2168) & 0xFFFFFFFF, ($l4 + 1000) & 0xFFFFFFFF);
if ((($l22 < 1))) { goto B1373; }
namespace\f64(($l4 + 1000) & 0xFFFFFFFF);
B1373:
if ((((namespace\__loadI328U($l4 + 2168)) < 2))) { goto B1378; }
namespace\f179(($l4 + 2168) & 0xFFFFFFFF);
B1378:
if ((((namespace\__loadI328U($l4 + 2360)) !== 4))) { goto B1272; }
$t361 = F185::run(($l4 + 2360) & 0xFFFFFFFF);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t361 ^ \PHP_INT_MIN)))) { goto B1272; }
F194::run(($l4 + 944) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, $l7);
namespace\f190(($l4 + 40) & 0xFFFFFFFF, ($l4 + 944) & 0xFFFFFFFF, 1098060, 0, 0, 0);
$l15 = $l34 + $l15;
$l7 = (namespace\__loadI64($l4 + 56));
$l22 = (namespace\__loadI64($l4 + 48));
$l5 = (namespace\__loadI32($l4 + 44));
$l13 = (namespace\__loadI32($l4 + 40));
if ((((namespace\__loadI328U($l4 + 944)) < 2))) { goto B1401; }
namespace\f179(($l4 + 944) & 0xFFFFFFFF);
B1401:
namespace\__storeI64($l4 + 936, $l7);
namespace\__storeI64($l4 + 928, $l22);
namespace\__storeI32($l4 + 924, $l5);
namespace\__storeI32($l4 + 920, $l13);
F227::run(($l4 + 2416) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, ($l4 + 920) & 0xFFFFFFFF, $l21, $l20, $l15, 0.0, $l14, ($l4 + 2880) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 936)) < 1))) { goto B1272; }
namespace\f64(($l4 + 920) & 0xFFFFFFFF);
goto B1272;
B1276:
if ((((namespace\__loadI328U($l4 + 2280)) < 2))) { goto B1274; }
namespace\f179(($l4 + 2280) & 0xFFFFFFFF);
goto B1274;
B1275:
if ((((namespace\__loadI328U($l4 + 2280)) < 2))) { goto B1274; }
namespace\f179(($l4 + 2280) & 0xFFFFFFFF);
B1274:
$l5 = (namespace\f74(($l4 + 2336) & 0xFFFFFFFF, 16, 1394500163));
namespace\__storeF64($l5 + 8, $l14);
namespace\__storeF64($l5, $l16);
goto B1272;
B1273:
if ((((namespace\__loadI328U($l4 + 2168)) < 2))) { goto B1272; }
namespace\f179(($l4 + 2168) & 0xFFFFFFFF);
B1272:
$t378 = namespace\__loadI64($l0 + 8);
$t379 = namespace\__loadI64($l4 + 2424);
if ((namespace\__ltu64(16777216, ((\is_int($v64 = $t378 + $t379) ? $v64 : namespace\__add64($t378, $t379)))))) { goto B1190; }
B1193:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B1190:
if ((((namespace\__loadI328U($l4 + 2360)) < 2))) { goto B1449; }
namespace\f179(($l4 + 2360) & 0xFFFFFFFF);
B1449:
if ((($l35 < 1))) { goto B1455; }
namespace\f64(($l4 + 2496) & 0xFFFFFFFF);
B1455:
if ((((namespace\__loadI328U($l4 + 2656)) < 2))) { goto B1460; }
namespace\f179(($l4 + 2656) & 0xFFFFFFFF);
B1460:
if ((((namespace\__loadI328U($l4 + 2712)) < 2))) { goto B1466; }
namespace\f179(($l4 + 2712) & 0xFFFFFFFF);
B1466:
if ((((namespace\__loadI328U($l4 + 2768)) < 2))) { goto B1188; }
B1189:
namespace\f179(($l4 + 2768) & 0xFFFFFFFF);
B1188:
if ((($l6 === 0))) { goto B1482; }
if (((($l29 & 1) === 0))) { goto B1481; }
if (((((int)(($l9 === 0))) === 0))) { goto B1480; }
$l5 = (namespace\__loadI32($l4 + 2336));
$t394 = namespace\__loadI64($l4 + 2344);
F2242::run($l0, $l5, $t394, 1, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF, ($l4 + 2544) & 0xFFFFFFFF, $l32);
if ((((namespace\__loadI64($l4 + 2352)) === 0))) { goto B1493; }
namespace\f85($l5);
B1493:
if ((($l12 < 1))) { goto B1499; }
namespace\f64(($l4 + 2520) & 0xFFFFFFFF);
B1499:
if ((((namespace\__loadI328U($l4 + 2544)) < 2))) { goto B1504; }
namespace\f179(($l4 + 2544) & 0xFFFFFFFF);
B1504:
if ((((namespace\__loadI328U($l4 + 2600)) >= 2))) { goto B1479; }
goto B1478;
B1482:
if ((((namespace\__loadI64($l4 + 2352)) === 0))) { goto B1515; }
namespace\f85((namespace\__loadI6432U($l4 + 2336)));
B1515:
if ((($l12 < 1))) { goto B1522; }
namespace\f64(($l4 + 2520) & 0xFFFFFFFF);
B1522:
if ((((namespace\__loadI328U($l4 + 2544)) < 2))) { goto B1527; }
namespace\f179(($l4 + 2544) & 0xFFFFFFFF);
B1527:
if ((((namespace\__loadI328U($l4 + 2600)) >= 2))) { goto B1479; }
goto B1478;
B1481:
if ((((namespace\__loadI64($l4 + 2352)) === 0))) { goto B1538; }
namespace\f85((namespace\__loadI6432U($l4 + 2336)));
B1538:
if ((($l12 < 1))) { goto B1545; }
namespace\f64(($l4 + 2520) & 0xFFFFFFFF);
B1545:
if ((((namespace\__loadI328U($l4 + 2544)) < 2))) { goto B1550; }
namespace\f179(($l4 + 2544) & 0xFFFFFFFF);
B1550:
if ((((namespace\__loadI328U($l4 + 2600)) >= 2))) { goto B1479; }
goto B1478;
B1480:
if ((((namespace\__loadI64($l4 + 2352)) === 0))) { goto B1561; }
namespace\f85((namespace\__loadI6432U($l4 + 2336)));
B1561:
if ((($l12 < 1))) { goto B1568; }
namespace\f64(($l4 + 2520) & 0xFFFFFFFF);
B1568:
if ((((namespace\__loadI328U($l4 + 2544)) < 2))) { goto B1573; }
namespace\f179(($l4 + 2544) & 0xFFFFFFFF);
B1573:
if ((((namespace\__loadI328U($l4 + 2600)) < 2))) { goto B1478; }
B1479:
namespace\f179(($l4 + 2600) & 0xFFFFFFFF);
B1478:
$l5 = (namespace\__loadI32($l4 + 2416));
$l8 = (namespace\__loadI64($l4 + 2424));
namespace\f213($l0, (($l8 === 0)) ? 1299392 : $l5, $l8);
if ((((namespace\__loadI64($l4 + 2432)) === 0))) { goto B1590; }
namespace\f85($l5);
B1590:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
if (((((namespace\__loadI64($l0 + 8)) ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
if ((((namespace\__loadI328U($l4 + 2880)) < 2))) { goto B1602; }
namespace\f179(($l4 + 2880) & 0xFFFFFFFF);
B1602:
if ((((namespace\__loadI328U($l4 + 3016)) < 2))) { goto B1608; }
namespace\f179(($l4 + 3016) & 0xFFFFFFFF);
B1608:
if ((((namespace\__loadI328U($l4 + 3072)) >= 2))) { goto B42; }
goto B41;
B1017:
if ((((namespace\__loadI328U($l4 + 3016)) < 2))) { goto B1619; }
namespace\f179(($l4 + 3016) & 0xFFFFFFFF);
B1619:
namespace\f183(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246952);
$t440 = namespace\__loadI328U($l4 + 4200);
$l5 = (namespace\__loadI328U($l4 + 4192));
$l6 = (($l5 === 1)) ? $t440 : 2;
$l6 = ((int)((($l6 & 255) === 2))) | $l6;
if ((($l5 < 2))) { goto B1631; }
namespace\f179(($l4 + 4192) & 0xFFFFFFFF);
B1631:
if (((($l6 & 1) === 0))) { goto B1636; }
namespace\f183(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1248008);
namespace\f183(($l4 + 4136) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1246952);
$t444 = namespace\__loadI328U($l4 + 4144);
$l5 = (namespace\__loadI328U($l4 + 4136));
$l6 = (($l5 === 1)) ? $t444 : 2;
$l6 = ((int)((($l6 & 255) === 2))) | $l6;
if ((($l5 < 2))) { goto B1646; }
namespace\f179(($l4 + 4136) & 0xFFFFFFFF);
B1646:
if (($l6 & 1)) { goto B1652; }
if ((((namespace\__loadI328U($l4 + 4248)) < 2))) { goto B1636; }
goto B1651;
B1652:
if (($l27)) { goto B1662; }
if ((($l24 <= (0.0)))) { goto B1662; }
$l3 = $l25 + ($l24 * (0.01));
$l22 = namespace\__sat_u64((F197::run(1.0, \ceil((namespace\__fdiv($l31, $l24))))));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l22 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1661; }
$l14 = $l26 + ($l24 * (namespace\__u64tof($l8)));
if (((((int)(($l14 > $l3))) === 0))) { goto B1675; }
if ((((namespace\__loadI328U($l4 + 4248)) >= 2))) { goto B1651; }
goto B1636;
B1675:
namespace\f183(($l4 + 4080) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246040);
$l5 = (namespace\__loadI328U($l4 + 4080));
$t458 = namespace\__loadI328U($l4 + 4088);
$l6 = ((int)(($l5 === 1))) & $t458;
if ((($l5 < 2))) { goto B1689; }
namespace\f179(($l4 + 4080) & 0xFFFFFFFF);
B1689:
$l15 = namespace\__fdiv((($l6) ? ($l25 - $l14) : ($l14 - $l26)), $l31);
F2241::run(($l4 + 328) & 0xFFFFFFFF, $l21, $l20, $l18 * ((($l15 < (0.0))) ? (0.0) : ((($l15 > (1.0))) ? (1.0) : $l15)), $l19);
$l15 = (namespace\__loadF64($l4 + 336));
$l16 = (namespace\__loadF64($l4 + 328));
namespace\f183(($l4 + 4024) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1247024);
F209::run(($l4 + 304) & 0xFFFFFFFF, $l14);
$l9 = (namespace\__loadI64($l4 + 320));
namespace\__storeI64($l4 + 3768, $l9);
namespace\__storeI64($l4 + 3760, (namespace\__loadI64($l4 + 312)));
namespace\__storeI64($l4 + 3752, (namespace\__loadI64($l4 + 304)));
F224::run(($l4 + 280) & 0xFFFFFFFF, ($l4 + 4024) & 0xFFFFFFFF, 1245680, 1245680, ($l4 + 3752) & 0xFFFFFFFF, 1245680);
$l10 = (namespace\__loadI64($l4 + 296));
$l7 = (namespace\__loadI64($l4 + 288));
$l5 = (namespace\__loadI32($l4 + 284));
$l6 = (namespace\__loadI32($l4 + 280));
if ((((namespace\__loadI328U($l4 + 4024)) < 2))) { goto B1718; }
namespace\f179(($l4 + 4024) & 0xFFFFFFFF);
B1718:
if ((($l9 < 1))) { goto B1724; }
namespace\f64(($l4 + 3752) & 0xFFFFFFFF);
B1724:
namespace\__storeI64($l4 + 3880, $l10);
namespace\__storeI64($l4 + 3872, $l7);
namespace\__storeI32($l4 + 3868, $l5);
namespace\__storeI32($l4 + 3864, $l6);
namespace\f183(($l4 + 3968) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1246544);
$l14 = (namespace\f196(($l4 + 3968) & 0xFFFFFFFF, 10.0));
if ((((namespace\__loadI328U($l4 + 3968)) < 2))) { goto B1736; }
namespace\f179(($l4 + 3968) & 0xFFFFFFFF);
B1736:
$l9 = (F226::run(($l4 + 3864) & 0xFFFFFFFF));
namespace\__store24($l4 + 3808, 0, 9, 1091067);
$l17 = (($l14 * (namespace\__u64tof($l9))) * (0.6)) + (4.0);
F209::run(($l4 + 256) & 0xFFFFFFFF, $l16 + ($l17 * (-0.5)));
namespace\__storeI64($l4 + 3712, (namespace\__loadI64($l4 + 272)));
namespace\__storeI64($l4 + 3704, (namespace\__loadI64($l4 + 264)));
namespace\__storeI64($l4 + 3696, (namespace\__loadI64($l4 + 256)));
namespace\f192(($l4 + 3696) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 3712)) < 1))) { goto B1757; }
namespace\f64(($l4 + 3696) & 0xFFFFFFFF);
B1757:
namespace\f187(($l4 + 3808) & 0xFFFFFFFF, 1090983, 5, 421802997);
F209::run(($l4 + 232) & 0xFFFFFFFF, $l15 + ($l14 * (-0.6)));
namespace\__storeI64($l4 + 3656, (namespace\__loadI64($l4 + 248)));
namespace\__storeI64($l4 + 3648, (namespace\__loadI64($l4 + 240)));
namespace\__storeI64($l4 + 3640, (namespace\__loadI64($l4 + 232)));
namespace\f192(($l4 + 3640) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 3656)) < 1))) { goto B1772; }
namespace\f64(($l4 + 3640) & 0xFFFFFFFF);
B1772:
namespace\f187(($l4 + 3808) & 0xFFFFFFFF, 1091406, 9, 421802997);
F209::run(($l4 + 208) & 0xFFFFFFFF, $l17);
namespace\__storeI64($l4 + 3480, (namespace\__loadI64($l4 + 224)));
namespace\__storeI64($l4 + 3472, (namespace\__loadI64($l4 + 216)));
namespace\__storeI64($l4 + 3464, (namespace\__loadI64($l4 + 208)));
namespace\f192(($l4 + 3464) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 3480)) < 1))) { goto B1787; }
namespace\f64(($l4 + 3464) & 0xFFFFFFFF);
B1787:
namespace\f187(($l4 + 3808) & 0xFFFFFFFF, 1091093, 10, 421802997);
F209::run(($l4 + 184) & 0xFFFFFFFF, $l14 * (1.2));
namespace\__storeI64($l4 + 3424, (namespace\__loadI64($l4 + 200)));
namespace\__storeI64($l4 + 3416, (namespace\__loadI64($l4 + 192)));
namespace\__storeI64($l4 + 3408, (namespace\__loadI64($l4 + 184)));
namespace\f192(($l4 + 3408) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 3424)) < 1))) { goto B1802; }
namespace\f64(($l4 + 3408) & 0xFFFFFFFF);
B1802:
namespace\f187(($l4 + 3808) & 0xFFFFFFFF, 1068730, 37, 421802997);
namespace\f188($l0, ($l4 + 3808) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 3824)) < 1))) { goto B1810; }
namespace\f64(($l4 + 3808) & 0xFFFFFFFF);
B1810:
F205::run($l0, ($l4 + 3864) & 0xFFFFFFFF, $l16, $l15, 1247864, ($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF, $l14, 1248224);
if ((((namespace\__loadI64($l4 + 3880)) < 1))) { goto B1817; }
namespace\f64(($l4 + 3864) & 0xFFFFFFFF);
B1817:
if ((($l8 === -1))) { goto B1660; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B1662:
if ((((namespace\__loadI328U($l4 + 4248)) >= 2))) { goto B1651; }
goto B1636;
B1661:
if ((((namespace\__loadI328U($l4 + 4248)) >= 2))) { goto B1651; }
goto B1636;
B1660:
namespace\f45(210901498, 186);
namespace\__trap();
B1651:
namespace\f179(($l4 + 4248) & 0xFFFFFFFF);
B1636:
if ((((namespace\__loadI328U($l4 + 2880)) < 2))) { goto B1844; }
namespace\f179(($l4 + 2880) & 0xFFFFFFFF);
B1844:
if ((((namespace\__loadI328U($l4 + 3072)) < 2))) { goto B41; }
B42:
namespace\f179(($l4 + 3072) & 0xFFFFFFFF);
B41:
$__bloodpdfEngineG0 = ($l4 + 4304) & 0xFFFFFFFF;
}
}
