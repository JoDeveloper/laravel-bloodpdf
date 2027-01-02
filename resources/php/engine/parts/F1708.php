<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1708 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0.0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0.0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0.0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0.0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0;
$l80 = 0.0;
$l81 = 0.0;
$l82 = 0.0;
$l17 = ($__bloodpdfEngineG0 - 4064) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
namespace\__fill($__bloodpdfEngineM, ($l17 + 1016) & 0xFFFFFFFF, 0, 224);
namespace\__fill($__bloodpdfEngineM, ($l17 + 641) & 0xFFFFFFFF, 0, 119);
namespace\__fill($__bloodpdfEngineM, ($l17 + 522) & 0xFFFFFFFF, 0, 119);
$l18 = (namespace\__loadI64($l1 + 8));
if (((((int)(($l18 === 0))) === 0))) { goto B74; }
$t2 = namespace\__loadI32($l1);
$t3 = namespace\__loadI64($l1 + 8);
$t4 = namespace\__loadI64($l1 + 16);
namespace\f150($t2, $t3, $t4);
$l19 = 0.0;
goto B73;
B74:
$l20 = (namespace\__loadI32($l0 + 728));
$l21 = (namespace\__loadI64($l0 + 736));
$l22 = (($l21 === 0)) ? 1299584 : $l20;
$l23 = ($l0 + 3024) & 0xFFFFFFFF;
$l24 = (namespace\__loadI64($l0 + 3160));
$l25 = (namespace\__loadI32($l0 + 3152));
$l26 = (namespace\__loadI32($l1));
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l32 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l19 = $l29;
$l33 = namespace\__mul32((($l32 & 0xFFFFFFFF)), 112);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === $l32))) { goto B114; }
$l34 = ($l26 + $l33) & 0xFFFFFFFF;
$l35 = (namespace\__loadF64((($l34 + 24) & 0xFFFFFFFF)));
$l36 = ($l34 + 88) & 0xFFFFFFFF;
$t12 = namespace\__loadI32($l36);
F537::run(($l17 + 1576) & 0xFFFFFFFF, $t12, $l23);
$l37 = (namespace\__loadI32((($l34 + 84) & 0xFFFFFFFF)));
if ((!(($l37 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B111; }
$l27 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
$l37 = ($l20 + ((($l37 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l37 + 3111)) === 0))) { goto B115; }
$l29 = 0.0;
$l38 = (namespace\__loadF64($l17 + 1576));
if (((((int)(($l38 >= (0.0)))) === 0))) { goto B140; }
$l29 = $l38;
if ((($l38 != (0.0)))) { goto B140; }
$l29 = 0.0;
B140:
$l35 = $l35 + $l29;
$l29 = (namespace\__loadF64($l17 + 1592));
if (((((int)(($l29 >= (0.0)))) === 0))) { goto B152; }
if ((($l29 != (0.0)))) { goto B151; }
B152:
$l29 = 0.0;
B151:
$l29 = $l35 + $l29;
$l30 = $l30 + $l29;
if (((((F1709::run($l34, $l20, $l21)) & 1) === 0))) { goto B164; }
if (((((int)(($l38 >= (0.0)))) === 0))) { goto B169; }
if ((($l38 != (0.0)))) { goto B168; }
B169:
$l38 = 0.0;
B168:
$t27 = F1710::run($l34, $l37, $l25, $l24);
$l29 = $l38 + $t27;
if ((($l19 > $l29))) { goto B107; }
if ((($l29 != $l29))) { goto B107; }
if ((($l19 != $l29))) { goto B106; }
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
goto B106;
B164:
$l33 = ($l33 + 112) & 0xFFFFFFFF;
$l32 = $l27;
if ((($l19 > $l29))) { continue 1; }
$l32 = $l27;
if ((($l29 != $l29))) { continue 1; }
break;
}
$l32 = $l27;
if ((($l19 != $l29))) { continue 1; }
break;
}
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
continue 1;
B115:
if (((((F1711::run($l34, $l20, $l21)) & 1) === 0))) { goto B206; }
$l33 = (namespace\__loadI32($l36));
if ((!(($l33 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B112; }
$l39 = (namespace\__loadI64($l34 + 40));
if ((($l39 === 0))) { goto B113; }
$l33 = ($l25 + ((($l33 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t40 = namespace\__loadF64($l33 + 64);
$t41 = namespace\__loadF64($l33 + 32);
$l34 = (namespace\__loadI32($l34 + 32));
$t43 = namespace\__loadF64($l34 + 24);
$l29 = ($t40 + $t41) + $t43;
if ((($l19 > $l29))) { goto B218; }
if ((($l29 != $l29))) { goto B218; }
if ((($l19 == $l29))) { goto B230; }
$l19 = $l29;
goto B218;
B230:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B218:
$l37 = ($l34 + 24) & 0xFFFFFFFF;
$l40 = 0;
goto B205;
B206:
if ((($l19 > $l35))) { goto B109; }
if ((($l35 != $l35))) { goto B109; }
$l29 = $l35;
if ((($l19 != $l35))) { goto B108; }
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
goto B108;
B205:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l34 = ($l37 + (namespace\__mul32((($l40 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l39 === $l40))) { goto B109; }
$l40 = (\is_int($v64 = $l40 + 1) ? $v64 : namespace\__add64($l40, 1));
$l29 = (namespace\__loadF64($l34));
$l33 = ($l34 + 112) & 0xFFFFFFFF;
$l34 = $l33;
if ((($l19 > $l29))) { continue 1; }
$l34 = $l33;
if ((($l29 != $l29))) { continue 1; }
break;
}
$l19 = (($l19 == $l29)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1]) : $l29;
continue 1;
}
B114:
if ((($l31 > $l30))) { goto B275; }
if ((($l30 != $l30))) { goto B275; }
if ((($l31 == $l30))) { goto B280; }
$l31 = $l30;
goto B275;
B280:
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l30))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
B275:
if ((!(($l2 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B288; }
$l41 = ($l20 + ((($l2 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l42 = (namespace\__loadI328U($l41 + 3128));
if (($l14 & 1)) { goto B296; }
namespace\f562(($l17 + 48) & 0xFFFFFFFF, ($l41 + 1496) & 0xFFFFFFFF, $l7);
if ((((namespace\__loadI64($l17 + 48)) === 1))) { goto B295; }
B296:
$l43 = ($l41 + 3120) & 0xFFFFFFFF;
$l44 = 0;
$l45 = 0.0;
goto B294;
B295:
$l43 = ($l41 + 3120) & 0xFFFFFFFF;
$l44 = 1;
$t62 = namespace\__loadI328U((($l41 + 3061) & 0xFFFFFFFF));
$t63 = namespace\__loadI64($l17 + 56);
$l45 = (F1254::run($t62, \unpack('e', \pack('q', $t63))[1], $l3, $l4, $l5, $l6));
$l35 = $l45;
$l30 = $l45;
if (((namespace\__loadI328U($l41 + 3120)))) { goto B110; }
B294:
$l29 = (namespace\__fdiv($l31, (namespace\__u64tof($l10)))) + (0.01);
if ((($l19 > $l29))) { goto B321; }
if ((($l29 != $l29))) { goto B321; }
if ((($l19 == $l29))) { goto B327; }
$l19 = $l29;
goto B321;
B327:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B321:
$t70 = namespace\__loadI32($l0 + 4352);
$l46 = (namespace\__loadI64($l0 + 4360));
$l47 = (($l46 === 0)) ? 1299584 : $t70;
$l34 = ($l26 + 40) & 0xFFFFFFFF;
$l27 = $l18;
$l32 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B345; }
$l40 = (namespace\__loadI64($l34));
$l40 = namespace\__add64($l32, ((((1 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN))) ? $l40 : 1));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B344; }
namespace\f45(236085858, 11);
namespace\__trap();
B345:
$l27 = (\is_int($v64 = $l32 + 2) ? $v64 : namespace\__add64($l32, 2));
if (((($l27 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B357; }
$l48 = ((($l27 ^ \PHP_INT_MIN) < (512 ^ \PHP_INT_MIN))) ? $l27 : 512;
$l49 = ($l26 + 84) & 0xFFFFFFFF;
$l36 = ($l21 & 0xFFFFFFFF);
$l50 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === $l48))) { goto B356; }
$l28 = $l19 + (0.5);
$l51 = 1;
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
$l37 = 0;
$l29 = 0.0;
$l35 = -1.0;
$l32 = 0;
$l2 = 0;
$l30 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l33 = ($l49 + (namespace\__mul32((($l32 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l34 = $l33;
if ((($l18 === $l32))) { goto B391; }
$l20 = (namespace\__loadI32($l34));
if ((($l20 >= $l36))) { goto B390; }
$l33 = ($l34 + 112) & 0xFFFFFFFF;
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if (((namespace\__loadI328U((($l22 + ((($l20 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3111)))) { continue 1; }
break;
}
$l33 = ($l34 + 4294967212) & 0xFFFFFFFF;
$l38 = (namespace\__loadF64($l33 + 24));
$l34 = ($l33 + 88) & 0xFFFFFFFF;
$t83 = namespace\__loadI32($l34);
F537::run(($l17 + 1608) & 0xFFFFFFFF, $t83, $l23);
$l52 = (F650::run($l33, $l22, $l21, 0));
if (((($l37 & 1) === 0))) { goto B417; }
if (((((F649::run($l33, $l22, $l21, 0)) & 255) === 7))) { goto B421; }
if (((($l2 & 255) !== 7))) { goto B420; }
B421:
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1));
if ((($l51 === 0))) { goto B389; }
$l29 = 0.0;
goto B416;
B420:
$l37 = 1;
$t90 = namespace\__loadF64($l17 + 1608);
$l30 = (F450::run($l30, $t90));
goto B387;
B417:
if ((($l51 !== 1))) { goto B388; }
$l51 = 1;
B416:
$l30 = 0.0;
$l37 = 0;
$l31 = (namespace\__loadF64($l17 + 1608));
if (((((int)(($l31 >= (0.0)))) === 0))) { goto B387; }
if ((($l31 == (0.0)))) { goto B387; }
$l30 = $l31;
goto B387;
B391:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B356; }
if ((($l35 <= (0.0)))) { goto B356; }
$l19 = $l19 + $l35;
continue 2;
B390:
namespace\f48(1407021002, 24);
namespace\__trap();
B389:
namespace\f45(1407021002, 65);
namespace\__trap();
B388:
$l30 = 0.0;
$l37 = 0;
B387:
$l30 = $l29 + $l30;
$l29 = $l38 + $l30;
if (((((F1711::run($l33, $l22, $l21)) & 1) === 0))) { goto B475; }
if (((((int)(($l29 > $l28))) === 0))) { goto B475; }
$l34 = (namespace\__loadI32($l34));
if ((!(($l34 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B473; }
$l34 = ($l25 + ((($l34 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t103 = namespace\__loadF64($l34 + 48);
$t104 = namespace\__loadF64($l34 + 80);
$l6 = $t103 + $t104;
$t105 = namespace\__loadF64($l34 + 32);
$t106 = namespace\__loadF64($l34 + 64);
$l29 = $t105 + $t106;
if ((((namespace\__loadI328U($l33 + 106)) !== 6))) { goto B492; }
$l53 = (namespace\__loadI64($l33 + 40));
$l31 = 0.0;
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l34 = ((namespace\__mul32((($l27 & 0xFFFFFFFF)), 112)) + 106) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l53 === $l27))) { goto B503; }
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l2 = (namespace\__loadI32($l33 + 32));
$l20 = ($l2 + $l34) & 0xFFFFFFFF;
$l14 = ($l34 + 112) & 0xFFFFFFFF;
$l34 = $l14;
if ((((namespace\__loadI328U($l20)) !== 7))) { continue 1; }
break;
}
$t114 = namespace\__loadF64((((($l2 + $l14) & 0xFFFFFFFF) + 4294967078) & 0xFFFFFFFF) + 24);
$l31 = $l31 + $t114;
continue 1;
B503:
break;
}
$l29 = ($l30 + $l29) + $l31;
$l40 = 0;
$l54 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l34 = ((namespace\__mul32((($l54 & 0xFFFFFFFF)), 112)) + 106) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l53 === $l54))) { goto B531; }
$l20 = (namespace\__loadI32($l33 + 32));
$l2 = ($l20 + $l34) & 0xFFFFFFFF;
$l54 = (\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1));
$l34 = ($l34 + 112) & 0xFFFFFFFF;
$l20 = ((($l20 + $l34) & 0xFFFFFFFF) + 4294967078) & 0xFFFFFFFF;
$t118 = ((namespace\__loadI328U($l2)) + 4294967288) & 0xFFFFFFFF;
if ($t118 === 0) { goto B543; } elseif ($t118 === 1) { continue 1; } elseif ($t118 === 2) { goto B532; } else { continue 1; }
B543:
break;
}
$l55 = (namespace\__loadI64($l20 + 40));
$l56 = (\is_int($v64 = $l55 + $l40) ? $v64 : namespace\__add64($l55, $l40));
$l27 = 0;
$l34 = 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l39 = (\is_int($v64 = $l40 + $l27) ? $v64 : namespace\__add64($l40, $l27));
if ((($l55 !== $l27))) { goto B558; }
$l40 = $l56;
continue 2;
B558:
$l30 = (namespace\__loadF64((((namespace\__loadI32($l20 + 32)) + $l34) & 0xFFFFFFFF)));
if ((((($l37 | ((int)(($l39 !== 0)))) & 1) === 0))) { goto B567; }
$l38 = $l29 + $l30;
if (((((int)(($l38 > $l28))) === 0))) { goto B567; }
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1));
if ((($l51 === 0))) { goto B370; }
$l29 = $l38 - $l19;
$l35 = (($l35 < (0.0))) ? $l29 : ((($l29 < $l35)) ? $l29 : $l35);
$l29 = $l31;
B567:
if (((($l27 ^ $l40) === -1))) { goto B369; }
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l34 = ($l34 + 112) & 0xFFFFFFFF;
$l29 = $l30 + $l29;
$l37 = 1;
continue 1;
}
B532:
$l30 = (namespace\__loadF64($l20 + 24));
if ((((($l37 | ((int)(($l40 !== 0)))) & 1) === 0))) { goto B591; }
$l38 = $l29 + $l30;
if (((((int)(($l38 > $l28))) === 0))) { goto B591; }
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1));
if ((($l51 === 0))) { goto B368; }
$l29 = $l38 - $l19;
$l35 = (($l35 < (0.0))) ? $l29 : ((($l29 < $l35)) ? $l29 : $l35);
$l29 = $l31;
B591:
$l40 = (\is_int($v64 = $l40 + 1) ? $v64 : namespace\__add64($l40, 1));
if ((($l40 === 0))) { goto B367; }
$l29 = $l30 + $l29;
$l37 = 1;
continue 1;
B531:
break;
}
$l29 = $l6 + $l29;
goto B474;
B492:
F446::run(($l17 + 3832) & 0xFFFFFFFF, $l33, $l23, $l47, $l46);
$l29 = $l30 + $l29;
$l30 = (namespace\__loadF64($l17 + 3840));
$l40 = 0;
$l34 = 24;
$l54 = (namespace\__loadI64($l33 + 40));
$l27 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B474; }
$l20 = ((namespace\__loadI32($l33 + 32)) + $l34) & 0xFFFFFFFF;
$l31 = (namespace\__loadF64((($l20 + 4294967280) & 0xFFFFFFFF)));
$l30 = $l31 - $l30;
if (((((int)(($l30 >= (0.0)))) === 0))) { goto B630; }
if ((($l30 != (0.0)))) { goto B629; }
B630:
$l30 = 0.0;
B629:
$l39 = (\is_int($v64 = $l40 + 1) ? $v64 : namespace\__add64($l40, 1));
$l7 = (($l39 === $l54)) ? $l6 : (0.0);
$l38 = (namespace\__loadF64($l20));
$l29 = $l29 + ($l7 + ($l30 + $l38));
if ((((int)(($l40 === 0))) & ($l37 ^ 1))) { goto B648; }
if (((((int)(($l29 > $l28))) === 0))) { goto B648; }
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1));
if ((($l51 === 0))) { goto B366; }
$l29 = $l29 - $l19;
$l35 = (($l35 < (0.0))) ? $l29 : ((($l29 < $l35)) ? $l29 : $l35);
$l29 = $l7 + $l38;
B648:
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l34 = ($l34 + 112) & 0xFFFFFFFF;
$l30 = $l38 + $l31;
$l37 = 1;
$l40 = $l39;
continue 1;
}
B475:
$l34 = $l37 & ((int)(($l29 > $l28)));
$l37 = 1;
if ((($l34 !== 1))) { goto B474; }
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1));
if ((($l51 === 0))) { goto B365; }
$l29 = $l29 - $l19;
$l35 = (($l35 < (0.0))) ? $l29 : ((($l29 < $l35)) ? $l29 : $l35);
$l29 = $l38;
B474:
$l2 = $l52 & 255;
$l30 = (namespace\__loadF64($l17 + 1624));
continue 1;
B473:
break;
}
break;
}
namespace\f48(1407021002, 112);
namespace\__trap();
B370:
namespace\f45(1407021002, 222);
namespace\__trap();
B369:
namespace\f45(1407021002, 237);
namespace\__trap();
B368:
namespace\f45(1407021002, 288);
namespace\__trap();
B367:
namespace\f45(1407021002, 303);
namespace\__trap();
B366:
namespace\f45(1407021002, 414);
namespace\__trap();
B365:
namespace\f45(1407021002, 485);
namespace\__trap();
B357:
namespace\f45(236085858, 22);
namespace\__trap();
B356:
if (($l44)) { goto B712; }
$l35 = $l19;
$l30 = $l19;
goto B110;
B712:
if ((($l19 < $l45))) { goto B719; }
if ((($l45 != $l45))) { goto B719; }
if ((($l19 == $l45))) { goto B724; }
$l35 = $l45;
$l30 = $l45;
goto B110;
B724:
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) | (\unpack('q', \pack('e', $l19))[1]))))[1];
$l35 = $l45;
goto B110;
B719:
$l35 = $l45;
$l30 = $l19;
goto B110;
B344:
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l34 = ($l34 + 112) & 0xFFFFFFFF;
$l32 = $l40;
continue 1;
}
B288:
namespace\f48(1515031057, 202);
namespace\__trap();
B113:
namespace\f48(1515031057, 137);
namespace\__trap();
B112:
namespace\f48(1515031057, 121);
namespace\__trap();
B111:
namespace\f48(1515031057, 42);
namespace\__trap();
B110:
$l34 = ($l26 + 106) & 0xFFFFFFFF;
$l32 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l18 === $l32))) { goto B759; }
$l33 = (namespace\__loadI328U($l34));
$l34 = ($l34 + 112) & 0xFFFFFFFF;
if ((($l33 === 3))) { continue 1; }
break;
}
B759:
if ((($l18 !== $l32))) { goto B776; }
if ((($l44 === 0))) { goto B776; }
$l33 = (namespace\__loadI32($l41 + 3024));
$l34 = (namespace\__loadI32($l41 + 3020));
$l20 = 0;
if ((((namespace\__loadI328U($l43)) !== 1))) { goto B786; }
$l20 = ((int)(($l34 > 1))) | ((int)(($l33 > 1)));
B786:
$l54 = 0;
namespace\__zero24($l17 + 1552);
if (($l20)) { goto B796; }
if ((($l34 > 2))) { goto B796; }
if ((($l33 < 3))) { goto B775; }
B796:
$l55 = ((($l33 > 1)) ? $l33 : 1);
$l51 = ((($l34 > 1)) ? $l34 : 1);
$l37 = ($l26 + 24) & 0xFFFFFFFF;
$l30 = $l35 + (0.5);
$l39 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l39 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B811; }
$l30 = $l35;
goto B775;
B811:
$l27 = (\is_int($v64 = $l18 - $l39) ? $v64 : namespace\__sub64($l18, $l39));
$l34 = ($l37 + (namespace\__mul32((($l39 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$l40 = (\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1));
$l20 = (int)(($l40 === 0));
$l32 = 0;
$l29 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l33 = (int)(($l27 === $l32));
if (($l33)) { goto B824; }
$t164 = namespace\__loadF64($l34);
$l29 = $l29 + $t164;
if ((($l32 === 0))) { goto B832; }
if ((($l29 <= $l30))) { goto B832; }
if (($l20)) { goto B773; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B832; }
$l53 = namespace\__sub64($l18, ((\is_int($v64 = $l39 + $l32) ? $v64 : namespace\__add64($l39, $l32))));
$l27 = $l32;
goto B823;
B832:
$l34 = ($l34 + 112) & 0xFFFFFFFF;
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
continue 1;
}
B824:
$l53 = 0;
if (($l20)) { goto B774; }
B823:
if ((!(($l51 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B854; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B854; }
if (($l33)) { goto B854; }
if ((!(($l53 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { goto B854; }
$l32 = (\is_int($v64 = $l55 - $l53) ? $v64 : namespace\__sub64($l55, $l53));
$l53 = (\is_int($v64 = $l27 - $l32) ? $v64 : namespace\__sub64($l27, $l32));
$l53 = ((($l51 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN))) ? $l53 : $l51;
$l27 = ((($l32 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))) ? (((($l53 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))) ? $l53 : $l27) : $l51;
B854:
$l54 = ((($l40 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l40 : $l54;
F836::run(($l17 + 1552) & 0xFFFFFFFF, $l27);
$l39 = (\is_int($v64 = $l27 + $l39) ? $v64 : namespace\__add64($l27, $l39));
continue 1;
}
B776:
namespace\__zero24($l17 + 1552);
B775:
namespace\__storeI328($l17 + 1408, 0);
namespace\__storeI64($l17 + 1536, 0);
namespace\__storeF64($l17 + 1544, $l9);
namespace\__storeI64($l17 + 1528, 0);
namespace\__storeI64($l17 + 1384, 0);
namespace\__storeI64($l17 + 1392, 0);
namespace\__storeI64($l17 + 1400, 0);
$l57 = ($l0 + 2776) & 0xFFFFFFFF;
$l58 = ($l0 + 4352) & 0xFFFFFFFF;
$l59 = $l30 + (0.5);
$l38 = $l11 + $l12;
$l5 = (namespace\__u64tof($l10)) + (-1.0);
$l60 = (namespace\__loadI328U($l43));
$l37 = $l44 & $l60;
$l61 = ((($l17 + 1408) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l52 = ((($l17 + 1608) & 0xFFFFFFFF) + 107) & 0xFFFFFFFF;
$l25 = ((($l17 + 1608) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF;
$l33 = ((($l17 + 1608) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l47 = ((($l17 + 3832) & 0xFFFFFFFF) + 107) & 0xFFFFFFFF;
$l41 = ((($l17 + 3832) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF;
$l34 = ((($l17 + 3832) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l62 = ((($l17 + 641) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l63 = ((($l17 + 522) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l20 = ($l17 + 96) & 0xFFFFFFFF;
$l64 = ((($l17 + 403) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l65 = ((($l17 + 1608) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l66 = (($l17 + 1408) & 0xFFFFFFFF) | 1;
$l67 = ((($l17 + 1016) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l48 = (namespace\__loadI64($l1 + 16));
$l68 = $l13 & 1;
$l22 = 0;
$l36 = 1;
$l14 = 0;
$l54 = 0;
$l21 = 0;
$l69 = 0;
$l31 = 0.0;
$l2 = 0;
$l29 = $l9;
$l32 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (($l22 & 1)) { goto B927; }
if ((!(($l54 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B926; }
B927:
if ((($l14 === 4096))) { goto B934; }
namespace\__storeI328($l17 + 1408, 0);
if (($l36 & 1)) { goto B933; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 176) & 0xFFFFFFFF, $l61, 112);
goto B922;
B934:
if (((($l22 & 1) === 0))) { goto B943; }
F634::run(($l17 + 1408) & 0xFFFFFFFF);
B943:
namespace\f150($l26, $l18, $l48);
if (((((int)(((namespace\__loadI64($l17 + 1568)) === 0))) === 0))) { goto B925; }
goto B924;
B933:
if (((($l54 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B923; }
namespace\f48(1515031057, 549);
namespace\__trap();
B926:
namespace\f150($l26, $l18, $l48);
if ((((namespace\__loadI64($l17 + 1568)) === 0))) { goto B924; }
B925:
namespace\f80((namespace\__loadI6432U($l17 + 1552)));
B924:
$l34 = 64;
$l33 = (int)((($l42 & 255) !== 0));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l27 = (namespace\__loadI64($l17 + 1392));
if ((($l27 === 0))) { goto B969; }
if (($l37)) { goto B979; }
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l32 === 0))) { goto B977; }
if ((!(($l32 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B969; }
if (($l34)) { goto B978; }
goto B969;
B979:
if ((($l34 === 0))) { goto B969; }
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l32 === 0))) { goto B970; }
B978:
namespace\__storeF64($l17 + 1544, $l9);
F1712::run($l0, ($l17 + 1384) & 0xFFFFFFFF, $l32, $l10, $l11, $l12, $l8, $l9, $l30, $l33, $l37, ($l17 + 1544) & 0xFFFFFFFF, ($l17 + 1536) & 0xFFFFFFFF, ($l17 + 1528) & 0xFFFFFFFF, $l15);
$l34 = ($l34 + 4294967295) & 0xFFFFFFFF;
continue 1;
B977:
break;
}
namespace\f45(1515031057, 1447);
namespace\__trap();
B970:
namespace\f45(1515031057, 1462);
namespace\__trap();
B969:
$t195 = namespace\__loadI32($l17 + 1384);
$t196 = namespace\__loadI64($l17 + 1400);
namespace\f150($t195, $l27, $t196);
if (((($l2 & ((int)(($l31 > (0.0))))) !== 1))) { goto B1013; }
$l29 = $l31 + ($l29 - $l9);
if ((((namespace\__loadI64($l17 + 1528)) === 0))) { goto B1017; }
if (((((int)(($l30 > (0.0)))) === 0))) { goto B1017; }
if ((($l30 < $l29))) { goto B1023; }
if ((($l29 != $l29))) { goto B1023; }
if ((($l30 != $l29))) { goto B1017; }
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) | (\unpack('q', \pack('e', $l30))[1]))))[1];
goto B1017;
B1023:
$l29 = $l30;
B1017:
$l30 = (namespace\__loadF64($l17 + 1536));
if ((($l30 > $l29))) { goto B1035; }
if ((($l29 != $l29))) { goto B1035; }
if ((($l30 == $l29))) { goto B1042; }
$l30 = $l29;
goto B1035;
B1042:
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l30))[1]))))[1];
B1035:
namespace\__storeF64($l17 + 1536, $l30);
B1013:
$l19 = (namespace\__loadF64($l17 + 1536));
$l29 = $l19;
if ((($l44 === 0))) { goto B1055; }
$l29 = $l19;
if (((($l60 & 1) === 0))) { goto B1055; }
$l29 = $l19;
if ((($l19 > $l45))) { goto B1055; }
$l29 = $l19;
if ((($l45 != $l45))) { goto B1055; }
if ((($l19 == $l45))) { goto B1067; }
$l29 = $l45;
goto B1055;
B1067:
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B1055:
$l27 = (namespace\__loadI64($l17 + 1528));
if ((($l27 === 0))) { goto B73; }
if (((((int)(($l29 > (0.0)))) === 0))) { goto B73; }
$l30 = $l12 * (0.5);
$l35 = $l9 + $l29;
$l32 = 0;
$l33 = $l42 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === $l32))) { goto B73; }
$l29 = namespace\__u64tof($l32);
if ((($l33 === 0))) { goto B1091; }
$l29 = ($l8 + ($l38 * ($l5 - $l29))) - $l30;
goto B1090;
B1091:
$l29 = $l30 + ($l11 + ($l8 + ($l38 * $l29)));
B1090:
$l34 = (namespace\f69($l16, 24, 3030062115));
namespace\__storeF64($l34 + 16, $l35);
namespace\__storeF64($l34 + 8, $l9);
namespace\__storeF64($l34, $l29);
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
continue 1;
}
B923:
F703::run(($l17 + 1608) & 0xFFFFFFFF, 0, 0);
if ((($l48 !== 0))) { goto B1109; }
namespace\__store24($l17 + 3832, 0, $l18, $l26);
namespace\f528(($l17 + 3832) & 0xFFFFFFFF, $l18, $l18, 3030062115);
$l48 = (namespace\__loadI64($l17 + 3848));
$l18 = (namespace\__loadI64($l17 + 3840));
$l26 = (namespace\__loadI32($l17 + 3832));
B1109:
$l22 = ($l26 + (namespace\__mul32((($l54 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l17 + 176) & 0xFFFFFFFF, $l22, 112);
namespace\__copy($__bloodpdfEngineM, $l22, ($l17 + 1608) & 0xFFFFFFFF, 112);
$l54 = (\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1));
B922:
namespace\__copy($__bloodpdfEngineM, ($l17 + 1272) & 0xFFFFFFFF, ($l17 + 176) & 0xFFFFFFFF, 112);
$l27 = (namespace\__loadI64($l0 + 736));
$l36 = (namespace\__loadI32($l17 + 1356));
if ((!(($l36 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1155; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l22 = (namespace\__loadI32($l0 + 728));
$l36 = ($l22 + ((($l36 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l36 + 3111)) === 0))) { goto B1163; }
$l19 = (namespace\__loadF64($l17 + 1296));
$t231 = namespace\__loadI32($l17 + 1360);
F537::run(($l17 + 1240) & 0xFFFFFFFF, $t231, $l23);
if (((($l2 & 1) === 0))) { goto B1175; }
$l35 = 0.0;
$l28 = 0.0;
if (((((int)(($l31 >= (0.0)))) === 0))) { goto B1180; }
$l28 = $l31;
if ((($l31 != (0.0)))) { goto B1180; }
$l28 = 0.0;
B1180:
$l6 = (namespace\__loadF64($l17 + 1240));
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B1188; }
$l35 = $l6;
if ((($l6 != (0.0)))) { goto B1188; }
$l35 = 0.0;
B1188:
$l35 = $l28 + $l35;
goto B1174;
B1175:
$l35 = 0.0;
$l6 = (namespace\__loadF64($l17 + 1240));
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B1174; }
if ((($l6 == (0.0)))) { goto B1174; }
$l35 = $l6;
B1174:
$l49 = $l2;
if (($l37)) { goto B1211; }
$l40 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l40 === 0))) { goto B1154; }
$l49 = ((int)((($l40 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) & $l2;
B1211:
$l7 = $l19;
$l22 = (F1709::run(($l17 + 176) & 0xFFFFFFFF, $l22, $l27));
if (((($l22 & 1) === 0))) { goto B1220; }
$t245 = namespace\__loadI32($l0 + 3152);
$t246 = namespace\__loadI64($l0 + 3160);
$l7 = (F1710::run(($l17 + 176) & 0xFFFFFFFF, $l36, $t245, $t246));
B1220:
$l28 = ($l30 - ($l29 - $l9)) - $l35;
if (((($l49 & ((int)(($l7 > ($l28 + (0.5)))))) !== 1))) { goto B1230; }
$l35 = (namespace\__loadF64($l17 + 1544));
if ((($l29 > $l35))) { goto B1234; }
if ((($l35 != $l35))) { goto B1234; }
if ((($l29 == $l35))) { goto B1241; }
$l29 = $l35;
goto B1234;
B1241:
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1];
B1234:
$l35 = (namespace\__loadF64($l17 + 1536));
$l29 = $l29 - $l9;
if ((($l35 > $l29))) { goto B1249; }
if ((($l29 != $l29))) { goto B1249; }
if ((($l35 == $l29))) { goto B1257; }
$l35 = $l29;
goto B1249;
B1257:
$l35 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l35))[1]))))[1];
B1249:
namespace\__storeF64($l17 + 1536, $l35);
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l32 === 0))) { goto B1153; }
namespace\__storeF64($l17 + 1544, $l9);
$l31 = 0.0;
$l35 = 0.0;
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B1272; }
$l35 = $l6;
if ((($l6 != (0.0)))) { goto B1272; }
$l35 = 0.0;
B1272:
$l69 = 0;
F1712::run($l0, ($l17 + 1384) & 0xFFFFFFFF, $l32, $l10, $l11, $l12, $l8, $l9, $l30, (int)((($l42 & 255) !== 0)), $l37, ($l17 + 1544) & 0xFFFFFFFF, ($l17 + 1536) & 0xFFFFFFFF, ($l17 + 1528) & 0xFFFFFFFF, $l15);
$l28 = $l30 - $l35;
$l21 = 0;
$l2 = 0;
$l29 = $l9;
B1230:
if (($l37)) { goto B1287; }
$l27 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l27 === 0))) { goto B1152; }
$l22 = $l22 & ((int)((($l27 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))));
B1287:
$l6 = namespace\__u64tof($l32);
$l6 = ($l42 & 255) ? ($l5 - $l6) : $l6;
$l35 = $l35 + $l29;
if (((($l22 & 1) === 0))) { goto B1299; }
if (((((int)(($l28 > (0.5)))) === 0))) { goto B1299; }
$l4 = $l28 + (0.5);
if (((((int)(($l19 > $l4))) === 0))) { goto B1299; }
if (((((int)(($l4 >= $l7))) === 0))) { goto B1299; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 1608) & 0xFFFFFFFF, ($l17 + 176) & 0xFFFFFFFF, 112);
F1713::run(($l17 + 1016) & 0xFFFFFFFF, $l0, ($l17 + 1608) & 0xFFFFFFFF, $l28);
namespace\__copy($__bloodpdfEngineM, ($l17 + 904) & 0xFFFFFFFF, ($l17 + 1016) & 0xFFFFFFFF, 112);
namespace\__fill($__bloodpdfEngineM, ($l17 + 1016) & 0xFFFFFFFF, 0, 112);
namespace\__copy($__bloodpdfEngineM, ($l17 + 792) & 0xFFFFFFFF, $l67, 112);
namespace\__fill($__bloodpdfEngineM, $l67, 0, 112);
$l19 = (namespace\__loadF64($l17 + 904));
$t267 = namespace\__loadF64($l17 + 912);
F580::run($l0, ($l17 + 904) & 0xFFFFFFFF, (($l8 + ($l38 * $l6)) + ($l19 - $l8)) - $l19, $l35 - $t267);
$l19 = (namespace\__loadF64($l17 + 1544));
$t269 = namespace\__loadF64($l17 + 928);
$l35 = $l35 + $t269;
if ((($l19 > $l35))) { goto B1319; }
if ((($l35 != $l35))) { goto B1319; }
if ((($l19 == $l35))) { goto B1328; }
$l19 = $l35;
goto B1319;
B1328:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B1319:
namespace\__storeF64($l17 + 1544, $l19);
$l28 = (namespace\__loadF64($l17 + 1536));
$l35 = $l19 - $l9;
if ((($l28 > $l35))) { goto B1337; }
if ((($l35 != $l35))) { goto B1337; }
if ((($l28 == $l35))) { goto B1345; }
$l28 = $l35;
goto B1337;
B1345:
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B1337:
namespace\__storeF64($l17 + 1536, $l28);
$l27 = (namespace\__loadI64($l17 + 1528));
namespace\__storeI64($l17 + 1528, ((($l27 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN))) ? $l32 : $l27);
namespace\f145($l15, ($l17 + 904) & 0xFFFFFFFF);
namespace\f145(($l17 + 1384) & 0xFFFFFFFF, ($l17 + 792) & 0xFFFFFFFF);
goto B1298;
B1299:
$l28 = (namespace\__loadF64($l17 + 1272));
$t279 = namespace\__loadF64($l17 + 1280);
F580::run($l0, ($l17 + 1272) & 0xFFFFFFFF, (($l8 + ($l38 * $l6)) + ($l28 - $l8)) - $l28, $l35 - $t279);
$l28 = $l19 + $l35;
$l19 = (namespace\__loadF64($l17 + 1256));
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B1367; }
if ((($l19 != (0.0)))) { goto B1366; }
B1367:
$l19 = 0.0;
B1366:
$l35 = (namespace\__loadF64($l17 + 1544));
$l19 = $l28 + $l19;
if ((($l35 > $l19))) { goto B1377; }
if ((($l19 != $l19))) { goto B1377; }
if ((($l35 == $l19))) { goto B1385; }
$l35 = $l19;
goto B1377;
B1385:
$l35 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l35))[1]))))[1];
B1377:
namespace\__storeF64($l17 + 1544, $l35);
$l19 = (namespace\__loadF64($l17 + 1536));
$l35 = $l35 - $l9;
if ((($l19 > $l35))) { goto B1394; }
if ((($l35 != $l35))) { goto B1394; }
if ((($l19 == $l35))) { goto B1402; }
$l19 = $l35;
goto B1394;
B1402:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B1394:
namespace\__storeF64($l17 + 1536, $l19);
$l27 = (namespace\__loadI64($l17 + 1528));
namespace\__storeI64($l17 + 1528, ((($l27 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN))) ? $l32 : $l27);
namespace\f145($l15, ($l17 + 1272) & 0xFFFFFFFF);
B1298:
$l22 = 0;
$l36 = 1;
continue 1;
B1163:
if ((((namespace\__loadI328U($l36 + 3112)) === 0))) { goto B1420; }
$l35 = (namespace\__loadF64($l17 + 1544));
if (((((int)(($l35 > $l29))) === 0))) { goto B1420; }
$l29 = $l35;
B1420:
$l36 = (F649::run(($l17 + 176) & 0xFFFFFFFF, $l22, $l27, 0));
$l22 = (F650::run(($l17 + 176) & 0xFFFFFFFF, $l22, $l27, 0));
$l35 = (namespace\__loadF64($l17 + 1296));
$t299 = namespace\__loadI32($l17 + 1360);
F537::run(($l17 + 760) & 0xFFFFFFFF, $t299, $l23);
$l70 = $l22 & 255;
if (($l2 & 1)) { goto B1447; }
$l2 = 0;
$l7 = 0.0;
if ((($l68 === 0))) { goto B1446; }
if ((($l32 !== 0))) { goto B1446; }
$l7 = 0.0;
$l32 = 0;
$l19 = (namespace\__loadF64($l17 + 760));
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B1446; }
if ((($l19 == (0.0)))) { goto B1446; }
$l7 = $l19;
goto B1446;
B1447:
$l19 = (namespace\__loadF64($l17 + 760));
$l7 = (F450::run($l31, $l19));
if (($l37)) { goto B1471; }
$l27 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l27 === 0))) { goto B1151; }
if (((($l27 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1471; }
$l22 = (int)(($l27 === 0));
$l3 = $l29 - $l9;
$l28 = ($l30 - $l3) - $l7;
$l2 = 1;
goto B1445;
B1471:
if (((($l36 & 255) === 7))) { goto B1485; }
$l2 = 1;
if (((($l69 & 255) !== 7))) { goto B1446; }
B1485:
$l29 = $l29 - $l9;
if (((((int)(($l31 >= (0.0)))) === 0))) { goto B1494; }
if ((($l31 != (0.0)))) { goto B1493; }
B1494:
$l31 = 0.0;
B1493:
$l28 = (namespace\__loadF64($l17 + 1536));
$l29 = $l29 + $l31;
if ((($l28 > $l29))) { goto B1502; }
if ((($l29 != $l29))) { goto B1502; }
if ((($l28 == $l29))) { goto B1510; }
$l28 = $l29;
goto B1502;
B1510:
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B1502:
namespace\__storeF64($l17 + 1536, $l28);
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l32 === 0))) { goto B1150; }
namespace\__storeF64($l17 + 1544, $l9);
$l31 = 0.0;
$l7 = 0.0;
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B1525; }
$l7 = $l19;
if ((($l19 != (0.0)))) { goto B1525; }
$l7 = 0.0;
B1525:
$l69 = 0;
F1712::run($l0, ($l17 + 1384) & 0xFFFFFFFF, $l32, $l10, $l11, $l12, $l8, $l9, $l30, (int)((($l42 & 255) !== 0)), $l37, ($l17 + 1544) & 0xFFFFFFFF, ($l17 + 1536) & 0xFFFFFFFF, ($l17 + 1528) & 0xFFFFFFFF, $l15);
$l21 = 0;
$l2 = 0;
$l29 = $l9;
B1446:
$l3 = $l29 - $l9;
$l28 = ($l30 - $l3) - $l7;
if (($l37)) { goto B1444; }
$l27 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
$l22 = (int)(($l27 === 0));
B1445:
if (($l22 & 1)) { goto B1149; }
if ((!(($l27 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1548; }
if ((($l35 > ($l28 + (0.5))))) { goto B1443; }
B1548:
$l27 = (namespace\__loadI64($l17 + 1560));
if ((($l27 === 0))) { goto B1442; }
goto B1136;
B1444:
if (((((int)(($l35 > ($l28 + (0.5))))) === 0))) { goto B1441; }
B1443:
$l71 = (namespace\__loadI32($l0 + 728));
$l50 = (namespace\__loadI64($l0 + 736));
if (((((F1711::run(($l17 + 176) & 0xFFFFFFFF, (($l50 === 0)) ? 1299584 : $l71, $l50)) & 1) === 0))) { goto B1563; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 176) & 0xFFFFFFFF, 112);
if ((((namespace\__loadI328U($l17 + 170)) !== 6))) { goto B1573; }
$l72 = (namespace\__loadI32($l17 + 148));
if ((!(($l72 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B1148; }
$l73 = 0.0;
$l19 = 0.0;
$l22 = ($l71 + ((($l72 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l74 = (namespace\__loadI328U($l22 + 3103));
if (($l74)) { goto B1583; }
$l19 = (namespace\__loadF64($l22 + 2936));
B1583:
$l75 = (namespace\__loadI32($l17 + 96));
$l27 = 0;
namespace\__storeI64($l20, 0);
$l51 = (namespace\__loadI64($l17 + 104));
namespace\__storeI64($l20 + 8, 0);
$l53 = (namespace\__loadI64($l17 + 112));
namespace\__storeI64($l20 + 16, 0);
namespace\__storeI64($l17 + 4040, 0);
namespace\__storeI64($l17 + 4048, 0);
namespace\__storeI64($l17 + 4056, 0);
namespace\__storeI64($l17 + 4016, 0);
namespace\__storeI64($l17 + 4024, 0);
namespace\__storeI64($l17 + 4032, 0);
namespace\__storeI64($l17 + 3992, 0);
namespace\__storeI64($l17 + 4000, 0);
namespace\__storeI64($l17 + 4008, 0);
namespace\__zero24($l17 + 3968);
namespace\__zero24($l17 + 3944);
$l76 = 4294967295;
$l4 = 0.0;
$l77 = (namespace\__loadI32($l17 + 152));
$l78 = $l77;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = ($l75 + (namespace\__mul32((($l27 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l51 === $l27))) { goto B1625; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3832) & 0xFFFFFFFF, $l22, 112);
if ((($l53 !== 0))) { goto B1631; }
F424::run(($l17 + 3832) & 0xFFFFFFFF);
B1631:
$l55 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l1 = (namespace\__loadI32($l17 + 3924));
$l13 = (namespace\__loadI32($l17 + 3920));
$l36 = (namespace\__loadI32($l17 + 3916));
$l40 = (namespace\__loadI64($l17 + 3880));
$l39 = (namespace\__loadI64($l17 + 3872));
$l43 = (namespace\__loadI32($l17 + 3868));
$l49 = (namespace\__loadI32($l17 + 3864));
$l35 = (namespace\__loadF64($l17 + 3856));
$l79 = (namespace\__loadI328U($l17 + 3938));
$t355 = ($l79 + 4294967289) & 0xFFFFFFFF;
if ($t355 === 0) { goto B1659; } elseif ($t355 === 1) { goto B1657; } elseif ($t355 === 2) { goto B1658; } elseif ($t355 === 3) { goto B1656; } else { goto B1655; }
B1659:
namespace\__storeI64($l33, (namespace\__loadI64($l34)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l34 + 8)));
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l34 + 16)));
namespace\__storeI32($l33 + 24, (namespace\__loadI32($l34 + 24)));
namespace\__storeI64($l17 + 1624, (namespace\__loadI64($l17 + 3848)));
namespace\__storeI64($l17 + 1616, (namespace\__loadI64($l17 + 3840)));
namespace\__storeI64($l17 + 1608, (namespace\__loadI64($l17 + 3832)));
namespace\__storeI64($l17 + 1656, $l40);
namespace\__storeI64($l17 + 1648, $l39);
namespace\__storeI32($l17 + 1644, $l43);
namespace\__storeI32($l17 + 1640, $l49);
namespace\__storeF64($l17 + 1632, $l35);
namespace\__storeI64($l25, (namespace\__loadI64($l41)));
namespace\__storeI3216($l25 + 8, (namespace\__loadI3216U($l41 + 8)));
namespace\__storeI32($l52, (namespace\__loadI32($l47)));
namespace\__storeI328($l52 + 4, (namespace\__loadI328U($l47 + 4)));
namespace\__storeI32($l17 + 1700, $l1);
namespace\__storeI32($l17 + 1696, $l13);
namespace\__storeI32($l17 + 1692, $l36);
namespace\__storeI328($l17 + 1714, 7);
$l4 = $l4 + ($l19 + $l35);
namespace\f145(($l17 + 3992) & 0xFFFFFFFF, ($l17 + 1608) & 0xFFFFFFFF);
$l27 = $l55;
continue 2;
B1658:
namespace\__storeI64($l33, (namespace\__loadI64($l34)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l34 + 8)));
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l34 + 16)));
namespace\__storeI32($l33 + 24, (namespace\__loadI32($l34 + 24)));
namespace\__storeI64($l17 + 1624, (namespace\__loadI64($l17 + 3848)));
namespace\__storeI64($l17 + 1616, (namespace\__loadI64($l17 + 3840)));
namespace\__storeI64($l17 + 1608, (namespace\__loadI64($l17 + 3832)));
namespace\__storeI64($l17 + 1656, $l40);
namespace\__storeI64($l17 + 1648, $l39);
namespace\__storeI32($l17 + 1644, $l43);
namespace\__storeI32($l17 + 1640, $l49);
namespace\__storeF64($l17 + 1632, $l35);
namespace\__storeI64($l25, (namespace\__loadI64($l41)));
namespace\__storeI3216($l25 + 8, (namespace\__loadI3216U($l41 + 8)));
namespace\__storeI32($l52, (namespace\__loadI32($l47)));
namespace\__storeI328($l52 + 4, (namespace\__loadI328U($l47 + 4)));
namespace\__storeI32($l17 + 1700, $l1);
namespace\__storeI32($l17 + 1696, $l13);
namespace\__storeI32($l17 + 1692, $l36);
namespace\__storeI328($l17 + 1714, 9);
namespace\f145(($l17 + 3968) & 0xFFFFFFFF, ($l17 + 1608) & 0xFFFFFFFF);
goto B1654;
B1657:
namespace\f442(0, 0, 0);
$l27 = $l39;
$l22 = $l49;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B1738; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3720) & 0xFFFFFFFF, $l22, 112);
if ((($l40 !== 0))) { goto B1744; }
F424::run(($l17 + 3720) & 0xFFFFFFFF);
B1744:
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
namespace\f145(($l17 + 3944) & 0xFFFFFFFF, ($l17 + 3720) & 0xFFFFFFFF);
continue 1;
}
B1738:
$l27 = (namespace\__loadI64(0 + 1299352));
$l56 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l56 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l56 + 1) ? $v64 : namespace\__add64($l56, 1)))) | ($l27 & -4294967296));
namespace\f150($l49, ($l49) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1299352, $l27);
$l76 = (($l76 === 4294967295)) ? $l1 : $l76;
$l27 = $l55;
$l78 = $l13;
$l72 = $l36;
continue 2;
B1656:
namespace\__storeI64($l33, (namespace\__loadI64($l34)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l34 + 8)));
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l34 + 16)));
namespace\__storeI32($l33 + 24, (namespace\__loadI32($l34 + 24)));
namespace\__storeI64($l17 + 1624, (namespace\__loadI64($l17 + 3848)));
namespace\__storeI64($l17 + 1616, (namespace\__loadI64($l17 + 3840)));
namespace\__storeI64($l17 + 1608, (namespace\__loadI64($l17 + 3832)));
namespace\__storeI64($l17 + 1656, $l40);
namespace\__storeI64($l17 + 1648, $l39);
namespace\__storeI32($l17 + 1644, $l43);
namespace\__storeI32($l17 + 1640, $l49);
namespace\__storeF64($l17 + 1632, $l35);
namespace\__storeI64($l25, (namespace\__loadI64($l41)));
namespace\__storeI3216($l25 + 8, (namespace\__loadI3216U($l41 + 8)));
namespace\__storeI32($l52, (namespace\__loadI32($l47)));
namespace\__storeI328($l52 + 4, (namespace\__loadI328U($l47 + 4)));
namespace\__storeI32($l17 + 1700, $l1);
namespace\__storeI32($l17 + 1696, $l13);
namespace\__storeI32($l17 + 1692, $l36);
namespace\__storeI328($l17 + 1714, 10);
namespace\f145(($l17 + 3944) & 0xFFFFFFFF, ($l17 + 1608) & 0xFFFFFFFF);
goto B1654;
B1655:
if ((!(($l36 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B1147; }
if ((((namespace\__loadI328U((($l71 + ((($l36 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3118)) === 0))) { goto B1653; }
namespace\__storeI64($l33, (namespace\__loadI64($l34)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l34 + 8)));
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l34 + 16)));
namespace\__storeI32($l33 + 24, (namespace\__loadI32($l34 + 24)));
namespace\__storeI64($l17 + 1624, (namespace\__loadI64($l17 + 3848)));
namespace\__storeI64($l17 + 1616, (namespace\__loadI64($l17 + 3840)));
namespace\__storeI64($l17 + 1608, (namespace\__loadI64($l17 + 3832)));
namespace\__storeI64($l17 + 1656, $l40);
namespace\__storeI64($l17 + 1648, $l39);
namespace\__storeI32($l17 + 1644, $l43);
namespace\__storeI32($l17 + 1640, $l49);
namespace\__storeF64($l17 + 1632, $l35);
namespace\__storeI64($l25, (namespace\__loadI64($l41)));
namespace\__storeI3216($l25 + 8, (namespace\__loadI3216U($l41 + 8)));
namespace\__storeI32($l52, (namespace\__loadI32($l47)));
namespace\__storeI328($l52 + 4, (namespace\__loadI328U($l47 + 4)));
namespace\__storeI32($l17 + 1700, $l1);
namespace\__storeI32($l17 + 1696, $l13);
namespace\__storeI32($l17 + 1692, $l36);
namespace\__storeI328($l17 + 1714, $l79);
namespace\f145(($l17 + 4016) & 0xFFFFFFFF, ($l17 + 1608) & 0xFFFFFFFF);
B1654:
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
continue 1;
B1653:
break;
}
namespace\__storeI64($l33, (namespace\__loadI64($l34)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l34 + 8)));
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l34 + 16)));
namespace\__storeI32($l33 + 24, (namespace\__loadI32($l34 + 24)));
namespace\__storeI64($l17 + 1624, (namespace\__loadI64($l17 + 3848)));
namespace\__storeI64($l17 + 1616, (namespace\__loadI64($l17 + 3840)));
namespace\__storeI64($l17 + 1608, (namespace\__loadI64($l17 + 3832)));
namespace\__storeI64($l17 + 1656, $l40);
namespace\__storeI64($l17 + 1648, $l39);
namespace\__storeI32($l17 + 1644, $l43);
namespace\__storeI32($l17 + 1640, $l49);
namespace\__storeF64($l17 + 1632, $l35);
namespace\__storeI64($l25, (namespace\__loadI64($l41)));
namespace\__storeI3216($l25 + 8, (namespace\__loadI3216U($l41 + 8)));
namespace\__storeI32($l52, (namespace\__loadI32($l47)));
namespace\__storeI328($l52 + 4, (namespace\__loadI328U($l47 + 4)));
namespace\__storeI32($l17 + 1700, $l1);
namespace\__storeI32($l17 + 1696, $l13);
namespace\__storeI32($l17 + 1692, $l36);
namespace\__storeI328($l17 + 1714, $l79);
$l73 = $l73 + $l35;
namespace\f145(($l17 + 4040) & 0xFFFFFFFF, ($l17 + 1608) & 0xFFFFFFFF);
$l27 = $l55;
continue 1;
B1625:
break;
}
$l27 = (namespace\__loadI64(0 + 1299352));
$l40 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l40 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l40 + 1) ? $v64 : namespace\__add64($l40, 1)))) | ($l27 & -4294967296));
namespace\f150($l75, ($l75) ? ((($l53 === 0)) ? $l51 : 0) : $l51, $l53);
namespace\__storeI6432(0 + 1299352, $l27);
$l40 = (namespace\__loadI64($l17 + 3952));
if ((((1 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B1889; }
$l40 = (namespace\__loadI64($l17 + 4056));
$l39 = (namespace\__loadI64($l17 + 4048));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 4040));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B1902; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 1608) & 0xFFFFFFFF, $l22, 112);
namespace\f145($l20, ($l17 + 1608) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
continue 1;
}
B1902:
$l27 = (namespace\__loadI64(0 + 1299352));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f150($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1299352, $l27);
$l40 = (namespace\__loadI64($l17 + 4008));
$l39 = (namespace\__loadI64($l17 + 4000));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3992));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B1928; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3608) & 0xFFFFFFFF, $l22, 112);
namespace\f145($l20, ($l17 + 3608) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
continue 1;
}
B1928:
$l27 = (namespace\__loadI64(0 + 1299352));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f150($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1299352, $l27);
namespace\__storeF64($l17 + 2440, (namespace\__loadF64($l17 + 88)));
namespace\__storeF64($l17 + 2432, (namespace\__loadF64($l17 + 80)));
namespace\__storeF64($l17 + 2424, (namespace\__loadF64($l17 + 72)));
namespace\__storeF64($l17 + 2416, (namespace\__loadF64($l17 + 64)));
F141::run(($l17 + 3496) & 0xFFFFFFFF, 8, ($l17 + 2416) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3944) & 0xFFFFFFFF);
namespace\__storeI32($l17 + 3588, $l76);
namespace\f145($l20, ($l17 + 3496) & 0xFFFFFFFF);
$l40 = (namespace\__loadI64($l17 + 3984));
$l39 = (namespace\__loadI64($l17 + 3976));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3968));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B1965; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3384) & 0xFFFFFFFF, $l22, 112);
namespace\f145($l20, ($l17 + 3384) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
continue 1;
}
B1965:
$l27 = (namespace\__loadI64(0 + 1299352));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f150($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1299352, $l27);
$l40 = (namespace\__loadI64($l17 + 4032));
$l39 = (namespace\__loadI64($l17 + 4024));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 4016));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B1572; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3272) & 0xFFFFFFFF, $l22, 112);
namespace\f145($l20, ($l17 + 3272) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
continue 1;
}
B1889:
$t443 = namespace\__loadI64($l0 + 3160);
if ((!(($l77 ^ \PHP_INT_MIN) < ($t443 ^ \PHP_INT_MIN)))) { goto B1146; }
$l36 = ((namespace\__loadI32($l0 + 3152)) + ((($l77 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t446 = namespace\__loadF64($l36 + 32);
$t447 = namespace\__loadF64($l36 + 64);
$l80 = $t446 + $t447;
$l35 = $l4 + ($l19 + ($l73 + $l80));
$l49 = (namespace\__loadI32($l17 + 3944));
$l22 = ($l49 + 24) & 0xFFFFFFFF;
$l6 = $l28 + (0.5);
$l81 = (namespace\__loadF64($l36 + 80));
$l82 = (namespace\__loadF64($l36 + 48));
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 !== $l27))) { goto B2022; }
$l27 = $l40;
goto B1139;
B2022:
$l28 = (namespace\__loadF64($l22));
if (((((int)((($l35 + $l28) <= $l6))) === 0))) { goto B1139; }
$l22 = ($l22 + 112) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l35 = $l35 + ($l19 + $l28);
continue 1;
}
B1573:
$l1 = (namespace\__loadI32($l17 + 148));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B1145; }
$t456 = namespace\__loadI64($l0 + 3160);
$l22 = (namespace\__loadI32($l17 + 152));
if ((!(($l22 ^ \PHP_INT_MIN) < ($t456 ^ \PHP_INT_MIN)))) { goto B1144; }
$l40 = (namespace\__loadI64($l17 + 104));
$l22 = ((namespace\__loadI32($l0 + 3152)) + ((($l22 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l19 = (namespace\__loadF64($l22 + 64));
$l73 = (namespace\__loadF64($l22 + 32));
$l35 = (namespace\__loadF64($l22 + 80));
$l6 = (namespace\__loadF64($l22 + 48));
$t465 = namespace\__loadI32($l0 + 4352);
$l27 = (namespace\__loadI64($l0 + 4360));
F446::run(($l17 + 3496) & 0xFFFFFFFF, ($l17 + 176) & 0xFFFFFFFF, $l23, (($l27 === 0)) ? 1299584 : $t465, $l27);
$l36 = 1;
$l49 = 1;
if (((((F1714::run(($l17 + 64) & 0xFFFFFFFF)) & 1) === 0))) { goto B2065; }
$l22 = ($l71 + ((($l1 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l36 = (namespace\__loadI32($l22 + 3024));
$l49 = (($l36 > 1)) ? $l36 : 1;
$l22 = (namespace\__loadI32($l22 + 3020));
$l36 = (($l22 > 1)) ? $l22 : 1;
B2065:
$l6 = $l6 + $l35;
$l1 = (namespace\__loadI32($l17 + 96));
$l22 = ($l1 + 24) & 0xFFFFFFFF;
$l39 = (\is_int($v64 = $l40 + -1) ? $v64 : namespace\__add64($l40, -1));
$l4 = $l28 + (0.5);
$l27 = 0;
$l80 = (namespace\__loadF64($l17 + 3504));
$l35 = $l80;
$l73 = $l73 + $l19;
$l19 = $l73;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 !== $l27))) { goto B2091; }
$l27 = $l40;
goto B1142;
B2091:
$l28 = (namespace\__loadF64((($l22 + 4294967280) & 0xFFFFFFFF)));
$l35 = $l28 - $l35;
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B2098; }
if ((($l35 != (0.0)))) { goto B2097; }
B2098:
$l35 = 0.0;
B2097:
$t477 = namespace\__loadF64($l22);
$t478 = $l19 + $l35;
$l35 = $t477;
$l19 = $t478 + $l35;
if (((((int)(((((($l39 === $l27)) ? $l6 : (0.0)) + $l19) <= $l4))) === 0))) { goto B2109; }
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
$l35 = $l35 + $l28;
continue 1;
B2109:
break;
}
if ((((int)(!(($l27 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) | ($l2 ^ 1))) { goto B1142; }
namespace\__copy($__bloodpdfEngineM, $l63, ($l17 + 176) & 0xFFFFFFFF, 112);
goto B1141;
B1572:
$l22 = 0;
$l27 = (namespace\__loadI64(0 + 1299352));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f150($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1299352, $l27);
namespace\__copy($__bloodpdfEngineM, $l62, ($l17 + 64) & 0xFFFFFFFF, 112);
goto B1138;
B1563:
$l27 = (namespace\__loadI64($l17 + 1560));
if (((((int)(($l27 === 0))) === 0))) { goto B1136; }
if (($l37)) { goto B1440; }
B1442:
$l27 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l27 === 0))) { goto B1143; }
if (($l2 & ((int)((($l27 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))))) { goto B1439; }
goto B1134;
B1441:
$l27 = (namespace\__loadI64($l17 + 1560));
if ((($l27 !== 0))) { goto B1136; }
B1440:
if ((($l2 === 0))) { goto B1134; }
B1439:
if (((((int)((($l35 + ($l3 + $l7)) > $l59))) === 0))) { goto B1134; }
goto B1135;
B1155:
namespace\f48(1515031057, 562);
namespace\__trap();
B1154:
namespace\f45(1515031057, 604);
namespace\__trap();
B1153:
namespace\f45(1515031057, 656);
namespace\__trap();
B1152:
namespace\f45(1515031057, 725);
namespace\__trap();
B1151:
namespace\f45(1515031057, 938);
namespace\__trap();
B1150:
namespace\f45(1515031057, 966);
namespace\__trap();
B1149:
namespace\f45(1515031057, 1024);
namespace\__trap();
B1148:
namespace\f48(1267697906, 7);
namespace\__trap();
B1147:
namespace\f48(1267697906, 127);
namespace\__trap();
B1146:
namespace\f48(1267697906, 224);
namespace\__trap();
B1145:
namespace\f48(1267697906, 855);
namespace\__trap();
B1144:
namespace\f48(1267697906, 864);
namespace\__trap();
B1143:
namespace\f45(1515031057, 1259);
namespace\__trap();
B1142:
if ((((int)(($l27 !== 0))) | ($l2 ^ 1))) { goto B1140; }
namespace\__copy($__bloodpdfEngineM, $l63, ($l17 + 176) & 0xFFFFFFFF, 112);
B1141:
$l49 = 0;
$l22 = 1;
goto B1137;
B1140:
$l39 = (((1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))) ? $l27 : 1;
if (((($l39 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B2211; }
namespace\__copy($__bloodpdfEngineM, $l62, ($l17 + 176) & 0xFFFFFFFF, 112);
$l49 = 1;
$l22 = 0;
goto B1137;
B2211:
$l27 = $l36;
if ((!(($l27 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B2220; }
$l51 = $l49;
$l53 = (\is_int($v64 = $l40 - $l39) ? $v64 : namespace\__sub64($l40, $l39));
if ((!(($l53 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B2220; }
$l51 = (\is_int($v64 = $l51 - $l53) ? $v64 : namespace\__sub64($l51, $l53));
$l53 = (\is_int($v64 = $l39 - $l51) ? $v64 : namespace\__sub64($l39, $l51));
$l53 = ((($l27 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN))) ? $l53 : $l27;
$l39 = ((($l51 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? (((($l53 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? $l53 : $l39) : $l27;
B2220:
$l27 = 0;
namespace\__storeI64($l20, 0);
namespace\__storeI64($l20 + 8, 0);
$l51 = (namespace\__loadI64($l17 + 112));
namespace\__storeI64($l20 + 16, 0);
$l22 = 0;
namespace\f73(($l17 + 24) & 0xFFFFFFFF, 0, 0, 0, 112, $l39, 0, 2535395813);
namespace\__storeI64($l17 + 2400, 0);
namespace\__storeI32($l17 + 2396, 0);
namespace\__storeI64($l17 + 2408, (namespace\__loadI64($l17 + 40)));
namespace\__storeI6432($l17 + 2392, (namespace\__loadI64($l17 + 24)));
$l53 = 0;
if ((($l40 === $l39))) { goto B2248; }
namespace\f73($l17, 0, 0, 0, 112, (\is_int($v64 = $l40 - $l39) ? $v64 : namespace\__sub64($l40, $l39)), 0, 2535395813);
$l22 = (namespace\__loadI32($l17));
$l53 = (namespace\__loadI64($l17 + 16));
B2248:
namespace\__store24($l17 + 2368, $l53, 0, $l22);
$l22 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 === $l27))) { goto B2262; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 1608) & 0xFFFFFFFF, $l22, 112);
if ((($l51 !== 0))) { goto B2268; }
F424::run(($l17 + 1608) & 0xFFFFFFFF);
B2268:
namespace\f145(((($l27 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? (($l17 + 2392) & 0xFFFFFFFF) : (($l17 + 2368) & 0xFFFFFFFF), ($l17 + 1608) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
continue 1;
}
B2262:
$l27 = (namespace\__loadI64(0 + 1299352));
$l39 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l39 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1)))) | ($l27 & -4294967296));
namespace\f150($l1, ($l1) ? ((($l51 === 0)) ? $l40 : 0) : $l40, $l51);
namespace\__storeI6432(0 + 1299352, $l27);
$l27 = (namespace\__loadI64($l17 + 2400));
$l40 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
if (((($l27 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B2286; }
$l22 = ((namespace\__loadI32($l17 + 2392)) + (namespace\__mul32((($l40 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t507 = namespace\__loadF64($l22 + 8);
$t508 = namespace\__loadF64($l22 + 24);
$l35 = ($t507 + $t508) - $l80;
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B2293; }
if ((($l35 != (0.0)))) { goto B2292; }
B2293:
$l35 = 0.0;
B2292:
$l4 = (namespace\__loadF64($l17 + 80));
namespace\__storeF64($l17 + 3400, $l4);
$l28 = (namespace\__loadF64($l17 + 72));
namespace\__storeF64($l17 + 3392, $l28);
$l81 = (namespace\__loadF64($l17 + 64));
namespace\__storeF64($l17 + 3384, $l81);
$l82 = (namespace\__loadF64($l17 + 3512));
namespace\__storeF64($l17 + 3288, $l82);
namespace\__storeF64($l17 + 3280, $l80);
$l80 = (namespace\__loadF64($l17 + 3496));
namespace\__storeF64($l17 + 3272, $l80);
namespace\__storeF64($l17 + 3296, $l35);
namespace\__storeF64($l17 + 3408, $l73 + $l35);
F1715::run(($l17 + 3720) & 0xFFFFFFFF, $l0, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 3384) & 0xFFFFFFFF, ($l17 + 3272) & 0xFFFFFFFF, 1, 0, ($l17 + 2392) & 0xFFFFFFFF);
$l27 = (namespace\__loadI64($l17 + 2376));
if ((($l27 === 0))) { goto B2285; }
$l22 = (namespace\__loadI32($l17 + 2368));
$l36 = ($l22 + (namespace\__mul32((($l27 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t519 = namespace\__loadF64((($l36 + 4294967192) & 0xFFFFFFFF));
$t520 = namespace\__loadF64((($l36 + 4294967208) & 0xFFFFFFFF));
$l35 = (namespace\__loadF64($l22 + 8));
$l19 = ($t519 + $t520) - $l35;
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B2330; }
if ((($l19 != (0.0)))) { goto B2329; }
B2330:
$l19 = 0.0;
B2329:
$l35 = $l28 - $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2347; }
F580::run($l0, $l22, 0.0, $l35);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
continue 1;
}
B2347:
namespace\__storeF64($l17 + 2432, $l4);
namespace\__storeF64($l17 + 2424, $l28);
namespace\__storeF64($l17 + 2416, $l81);
namespace\__storeF64($l17 + 2936, $l82);
namespace\__storeF64($l17 + 2928, $l28);
namespace\__storeF64($l17 + 2920, $l80);
namespace\__storeF64($l17 + 2944, $l19);
namespace\__storeF64($l17 + 2440, $l6 + $l19);
$l22 = 0;
F1715::run(($l17 + 3608) & 0xFFFFFFFF, $l0, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 2416) & 0xFFFFFFFF, ($l17 + 2920) & 0xFFFFFFFF, 0, 1, ($l17 + 2368) & 0xFFFFFFFF);
namespace\f442(0, 0, 0);
namespace\__copy($__bloodpdfEngineM, $l62, ($l17 + 3720) & 0xFFFFFFFF, 112);
namespace\__copy($__bloodpdfEngineM, $l63, ($l17 + 3608) & 0xFFFFFFFF, 112);
$l49 = 0;
goto B1137;
B2286:
namespace\f45(1267697906, 1117);
namespace\__trap();
B2285:
namespace\f48(1267697906, 1169);
namespace\__trap();
B1139:
if ((((int)(($l27 !== 0))) | ($l2 ^ 1))) { goto B2380; }
$l40 = (namespace\__loadI64($l17 + 4056));
$l39 = (namespace\__loadI64($l17 + 4048));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 4040));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2391; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 1608) & 0xFFFFFFFF, $l22, 112);
namespace\f145($l20, ($l17 + 1608) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
continue 1;
}
B2391:
$l27 = (namespace\__loadI64(0 + 1299352));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f150($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1299352, $l27);
$l40 = (namespace\__loadI64($l17 + 4008));
$l39 = (namespace\__loadI64($l17 + 4000));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3992));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2417; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3608) & 0xFFFFFFFF, $l22, 112);
namespace\f145($l20, ($l17 + 3608) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
continue 1;
}
B2417:
$l27 = (namespace\__loadI64(0 + 1299352));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f150($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1299352, $l27);
$t536 = namespace\__loadF64($l17 + 72);
$l19 = $l4 + ($l80 + ($l73 + $t536));
$l35 = (((namespace\__loadF64($l17 + 88)) - $l73) - $l80) - $l4;
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B2438; }
if ((($l35 != (0.0)))) { goto B2437; }
B2438:
$l35 = 0.0;
B2437:
namespace\__storeF64($l17 + 2440, $l35);
namespace\__storeF64($l17 + 2432, (namespace\__loadF64($l17 + 80)));
namespace\__storeF64($l17 + 2424, $l19);
namespace\__storeF64($l17 + 2416, (namespace\__loadF64($l17 + 64)));
F141::run(($l17 + 3496) & 0xFFFFFFFF, 8, ($l17 + 2416) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3944) & 0xFFFFFFFF);
namespace\__storeI32($l17 + 3588, $l76);
namespace\f145($l20, ($l17 + 3496) & 0xFFFFFFFF);
$l40 = (namespace\__loadI64($l17 + 3984));
$l39 = (namespace\__loadI64($l17 + 3976));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3968));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2465; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3384) & 0xFFFFFFFF, $l22, 112);
namespace\f145($l20, ($l17 + 3384) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
continue 1;
}
B2465:
$l27 = (namespace\__loadI64(0 + 1299352));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f150($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1299352, $l27);
$l40 = (namespace\__loadI64($l17 + 4032));
$l39 = (namespace\__loadI64($l17 + 4024));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 4016));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2491; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3272) & 0xFFFFFFFF, $l22, 112);
namespace\f145($l20, ($l17 + 3272) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
continue 1;
}
B2491:
$l49 = 0;
$l27 = (namespace\__loadI64(0 + 1299352));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f150($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1299352, $l27);
namespace\__copy($__bloodpdfEngineM, $l63, ($l17 + 64) & 0xFFFFFFFF, 112);
$l22 = 1;
goto B1137;
B2380:
$l39 = (((1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))) ? $l27 : 1;
if (((($l39 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B2514; }
$l40 = (namespace\__loadI64($l17 + 4056));
$l39 = (namespace\__loadI64($l17 + 4048));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 4040));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2526; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 1608) & 0xFFFFFFFF, $l22, 112);
namespace\f145($l20, ($l17 + 1608) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
continue 1;
}
B2526:
$l27 = (namespace\__loadI64(0 + 1299352));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f150($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1299352, $l27);
$l40 = (namespace\__loadI64($l17 + 4008));
$l39 = (namespace\__loadI64($l17 + 4000));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3992));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2552; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3608) & 0xFFFFFFFF, $l22, 112);
namespace\f145($l20, ($l17 + 3608) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
continue 1;
}
B2552:
$l27 = (namespace\__loadI64(0 + 1299352));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f150($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1299352, $l27);
$t563 = namespace\__loadF64($l17 + 72);
$l19 = $l4 + ($l80 + ($l73 + $t563));
$l35 = (((namespace\__loadF64($l17 + 88)) - $l73) - $l80) - $l4;
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B2573; }
if ((($l35 != (0.0)))) { goto B2572; }
B2573:
$l35 = 0.0;
B2572:
namespace\__storeF64($l17 + 2440, $l35);
namespace\__storeF64($l17 + 2432, (namespace\__loadF64($l17 + 80)));
namespace\__storeF64($l17 + 2424, $l19);
namespace\__storeF64($l17 + 2416, (namespace\__loadF64($l17 + 64)));
F141::run(($l17 + 3496) & 0xFFFFFFFF, 8, ($l17 + 2416) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3944) & 0xFFFFFFFF);
namespace\__storeI32($l17 + 3588, $l76);
namespace\f145($l20, ($l17 + 3496) & 0xFFFFFFFF);
$l40 = (namespace\__loadI64($l17 + 3984));
$l39 = (namespace\__loadI64($l17 + 3976));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3968));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2600; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3384) & 0xFFFFFFFF, $l22, 112);
namespace\f145($l20, ($l17 + 3384) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
continue 1;
}
B2600:
$l27 = (namespace\__loadI64(0 + 1299352));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f150($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1299352, $l27);
$l40 = (namespace\__loadI64($l17 + 4032));
$l39 = (namespace\__loadI64($l17 + 4024));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 4016));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2626; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3272) & 0xFFFFFFFF, $l22, 112);
namespace\f145($l20, ($l17 + 3272) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
continue 1;
}
B2626:
$l22 = 0;
$l27 = (namespace\__loadI64(0 + 1299352));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f150($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1299352, $l27);
namespace\__copy($__bloodpdfEngineM, $l62, ($l17 + 64) & 0xFFFFFFFF, 112);
goto B1138;
B2514:
$l27 = 0;
namespace\__zero24($l17 + 3248);
namespace\__storeI64($l17 + 3224, 0);
namespace\__storeI64($l17 + 3232, 0);
namespace\__storeI64($l17 + 3240, 0);
$l51 = (namespace\__loadI64($l17 + 3960));
$l22 = $l49;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 === $l27))) { goto B2658; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3608) & 0xFFFFFFFF, $l22, 112);
namespace\f145(((($l27 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? (($l17 + 3248) & 0xFFFFFFFF) : (($l17 + 3224) & 0xFFFFFFFF), ($l17 + 3608) & 0xFFFFFFFF);
$l22 = ($l22 + 112) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
continue 1;
}
B2658:
$l27 = (namespace\__loadI64(0 + 1299352));
$l39 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l39 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1)))) | ($l27 & -4294967296));
namespace\f150($l49, ($l49) ? ((($l51 === 0)) ? $l40 : 0) : $l40, $l51);
namespace\__storeI6432(0 + 1299352, $l27);
namespace\__storeI64($l17 + 3200, 0);
namespace\__storeI64($l17 + 3208, 0);
namespace\__storeI64($l17 + 3216, 0);
$l40 = (namespace\__loadI64($l17 + 4000));
$l27 = $l40;
$l36 = (namespace\__loadI32($l17 + 3992));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2685; }
F657::run(($l17 + 1608) & 0xFFFFFFFF, $l22, $l57, $l58);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
namespace\f145(($l17 + 3200) & 0xFFFFFFFF, ($l17 + 1608) & 0xFFFFFFFF);
continue 1;
}
B2685:
namespace\__zero24($l17 + 3176);
$l39 = (namespace\__loadI64($l17 + 4056));
$l51 = (namespace\__loadI64($l17 + 4048));
$l27 = $l51;
$l49 = (namespace\__loadI32($l17 + 4040));
$l22 = $l49;
$l6 = (namespace\__loadF64($l17 + 72));
$l35 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2711; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3064) & 0xFFFFFFFF, $l22, 112);
$t590 = namespace\__loadF64($l17 + 3072);
F580::run($l0, ($l17 + 3064) & 0xFFFFFFFF, 0.0, $l35 - $t590);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
$t591 = namespace\__loadF64($l17 + 3088);
$l35 = $l35 + $t591;
namespace\f145(($l17 + 3176) & 0xFFFFFFFF, ($l17 + 3064) & 0xFFFFFFFF);
continue 1;
}
B2711:
$l27 = (namespace\__loadI64(0 + 1299352));
$l53 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l53 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l53 + 1) ? $v64 : namespace\__add64($l53, 1)))) | ($l27 & -4294967296));
namespace\f150($l49, ($l49) ? ((($l39 === 0)) ? $l51 : 0) : $l51, $l39);
namespace\__storeI6432(0 + 1299352, $l27);
$l35 = ($l19 + $l80) + $l35;
$l39 = (namespace\__loadI64($l17 + 4008));
$l27 = $l40;
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2738; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 2952) & 0xFFFFFFFF, $l22, 112);
$t595 = namespace\__loadF64($l17 + 2960);
F580::run($l0, ($l17 + 2952) & 0xFFFFFFFF, 0.0, $l35 - $t595);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
$t596 = namespace\__loadF64($l17 + 2976);
$l35 = $l35 + ($l19 + $t596);
namespace\f145(($l17 + 3176) & 0xFFFFFFFF, ($l17 + 2952) & 0xFFFFFFFF);
continue 1;
}
B2738:
$l27 = (namespace\__loadI64(0 + 1299352));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f150($l36, ($l36) ? ((($l39 === 0)) ? $l40 : 0) : $l40, $l39);
namespace\__storeI6432(0 + 1299352, $l27);
$l22 = (namespace\__loadI32($l17 + 3248));
$l27 = (namespace\__loadI64($l17 + 3256));
$l28 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2765; }
$t601 = namespace\__loadF64((($l22 + 8) & 0xFFFFFFFF));
F580::run($l0, $l22, 0.0, $l28 - $t601);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$t602 = namespace\__loadF64((($l22 + 24) & 0xFFFFFFFF));
$l28 = $l28 + ($l19 + $t602);
$l22 = ($l22 + 112) & 0xFFFFFFFF;
continue 1;
}
B2765:
$l4 = ($l28 - $l35) - $l19;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B2780; }
if ((($l4 != (0.0)))) { goto B2779; }
B2780:
$l4 = 0.0;
B2779:
namespace\__storeF64($l17 + 2360, $l4);
$l4 = (namespace\__loadF64($l17 + 80));
namespace\__storeF64($l17 + 2352, $l4);
namespace\__storeF64($l17 + 2344, $l35);
$l73 = (namespace\__loadF64($l17 + 64));
namespace\__storeF64($l17 + 2336, $l73);
F141::run(($l17 + 3496) & 0xFFFFFFFF, 8, ($l17 + 2336) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3248) & 0xFFFFFFFF);
namespace\__storeI32($l17 + 3588, $l76);
namespace\f145(($l17 + 3176) & 0xFFFFFFFF, ($l17 + 3496) & 0xFFFFFFFF);
namespace\__storeF64($l17 + 2936, $l4);
namespace\__storeF64($l17 + 2920, $l73);
namespace\__storeF64($l17 + 2928, $l6);
namespace\__storeF64($l17 + 2944, $l28 - $l6);
F1715::run(($l17 + 3384) & 0xFFFFFFFF, $l0, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 2920) & 0xFFFFFFFF, ($l17 + 2920) & 0xFFFFFFFF, 1, 0, ($l17 + 3176) & 0xFFFFFFFF);
namespace\__zero24($l17 + 2896);
$l40 = (namespace\__loadI64($l17 + 3208));
$l49 = ((int)(($l40 !== 0))) | $l74;
$l28 = $l19 + ((($l49) ? $l80 : (0.0)) + $l6);
$l39 = (namespace\__loadI64($l17 + 3216));
$l27 = $l40;
$l36 = (namespace\__loadI32($l17 + 3200));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2818; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 2784) & 0xFFFFFFFF, $l22, 112);
$t611 = namespace\__loadF64($l17 + 2792);
F580::run($l0, ($l17 + 2784) & 0xFFFFFFFF, 0.0, $l28 - $t611);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
$t612 = namespace\__loadF64($l17 + 2808);
$l28 = $l28 + ($l19 + $t612);
namespace\f145(($l17 + 2896) & 0xFFFFFFFF, ($l17 + 2784) & 0xFFFFFFFF);
continue 1;
}
B2818:
$l27 = (namespace\__loadI64(0 + 1299352));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f150($l36, ($l36) ? ((($l39 === 0)) ? $l40 : 0) : $l40, $l39);
namespace\__storeI6432(0 + 1299352, $l27);
$l22 = (namespace\__loadI32($l17 + 3224));
$l27 = (namespace\__loadI64($l17 + 3232));
$l35 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2845; }
$t617 = namespace\__loadF64((($l22 + 8) & 0xFFFFFFFF));
F580::run($l0, $l22, 0.0, $l35 - $t617);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$t618 = namespace\__loadF64((($l22 + 24) & 0xFFFFFFFF));
$l35 = $l35 + ($l19 + $t618);
$l22 = ($l22 + 112) & 0xFFFFFFFF;
continue 1;
}
B2845:
$l80 = ($l35 - $l28) - $l19;
if (((((int)(($l80 >= (0.0)))) === 0))) { goto B2860; }
if ((($l80 != (0.0)))) { goto B2859; }
B2860:
$l80 = 0.0;
B2859:
namespace\__storeF64($l17 + 2328, $l80);
namespace\__storeF64($l17 + 2320, $l4);
namespace\__storeF64($l17 + 2312, $l28);
namespace\__storeF64($l17 + 2304, $l73);
F141::run(($l17 + 3272) & 0xFFFFFFFF, 8, ($l17 + 2304) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3224) & 0xFFFFFFFF);
if ((($l76 === 4294967295))) { goto B2874; }
$l27 = (namespace\__loadI64($l0 + 4360));
if ((!(($l76 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B2874; }
$t624 = namespace\__loadI32($l58);
namespace\__copy($__bloodpdfEngineM, ($l17 + 1608) & 0xFFFFFFFF, ($t624 + ((($l76 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF, 696);
F659::run(($l17 + 1608) & 0xFFFFFFFF);
$t625 = namespace\f69($l58, 696, 2535395813);
namespace\__copy($__bloodpdfEngineM, $t625, ($l17 + 1608) & 0xFFFFFFFF, 696);
namespace\__storeI6432($l17 + 3364, $l27);
B2874:
namespace\f145(($l17 + 2896) & 0xFFFFFFFF, ($l17 + 3272) & 0xFFFFFFFF);
$l40 = (namespace\__loadI64($l17 + 3984));
$l39 = (namespace\__loadI64($l17 + 3976));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3968));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2897; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 2672) & 0xFFFFFFFF, $l22, 112);
$t630 = namespace\__loadF64($l17 + 2680);
F580::run($l0, ($l17 + 2672) & 0xFFFFFFFF, 0.0, $l35 - $t630);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
$t631 = namespace\__loadF64($l17 + 2696);
$l35 = $l35 + ($l19 + $t631);
namespace\f145(($l17 + 2896) & 0xFFFFFFFF, ($l17 + 2672) & 0xFFFFFFFF);
continue 1;
}
B2897:
$l27 = (namespace\__loadI64(0 + 1299352));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f150($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1299352, $l27);
$l40 = (namespace\__loadI64($l17 + 4032));
$l39 = (namespace\__loadI64($l17 + 4024));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 4016));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2927; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 2560) & 0xFFFFFFFF, $l22, 112);
$t637 = namespace\__loadF64($l17 + 2568);
F580::run($l0, ($l17 + 2560) & 0xFFFFFFFF, 0.0, $l35 - $t637);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 112) & 0xFFFFFFFF;
$t638 = namespace\__loadF64($l17 + 2584);
$l35 = $l35 + $t638;
namespace\f145(($l17 + 2896) & 0xFFFFFFFF, ($l17 + 2560) & 0xFFFFFFFF);
continue 1;
}
B2927:
$l22 = 0;
$l27 = (namespace\__loadI64(0 + 1299352));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f150($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1299352, $l27);
namespace\__storeF64($l17 + 2544, $l4);
namespace\__storeF64($l17 + 2528, $l73);
namespace\__storeF64($l17 + 2536, $l6);
namespace\__storeF64($l17 + 2552, ($l82 + $l81) + ($l35 - $l6));
F1715::run(($l17 + 2416) & 0xFFFFFFFF, $l0, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 2528) & 0xFFFFFFFF, ($l17 + 2528) & 0xFFFFFFFF, $l49, 1, ($l17 + 2896) & 0xFFFFFFFF);
namespace\f442(0, 0, 0);
namespace\__copy($__bloodpdfEngineM, $l62, ($l17 + 3384) & 0xFFFFFFFF, 112);
namespace\__copy($__bloodpdfEngineM, $l63, ($l17 + 2416) & 0xFFFFFFFF, 112);
$l49 = 0;
goto B1137;
B1138:
$l49 = 1;
B1137:
namespace\__copy($__bloodpdfEngineM, ($l17 + 1608) & 0xFFFFFFFF, ($l17 + 641) & 0xFFFFFFFF, 119);
namespace\__fill($__bloodpdfEngineM, ($l17 + 641) & 0xFFFFFFFF, 0, 119);
namespace\__copy($__bloodpdfEngineM, ($l17 + 403) & 0xFFFFFFFF, ($l17 + 522) & 0xFFFFFFFF, 119);
namespace\__fill($__bloodpdfEngineM, ($l17 + 522) & 0xFFFFFFFF, 0, 119);
if (($l22)) { goto B2969; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 288) & 0xFFFFFFFF, $l65, 112);
$t641 = namespace\__loadF64($l17 + 784);
$l35 = namespace\__u64tof($l32);
$l22 = $l42 & 255;
$t642 = namespace\__loadF64($l17 + 288);
$l29 = $l29 + $l7;
$t643 = namespace\__loadF64($l17 + 296);
F580::run($l0, ($l17 + 288) & 0xFFFFFFFF, ($t641 + ($l8 + ($l38 * (($l22) ? ($l5 - $l35) : $l35)))) - $t642, $l29 - $t643);
$l19 = (namespace\__loadF64($l17 + 1536));
$t645 = namespace\__loadF64($l17 + 312);
$l29 = $l29 + $t645;
$l35 = $l29 - $l9;
if ((($l19 > $l35))) { goto B2980; }
if ((($l35 != $l35))) { goto B2980; }
if ((($l19 == $l35))) { goto B2990; }
$l19 = $l35;
goto B2980;
B2990:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B2980:
namespace\__storeF64($l17 + 1536, $l19);
$l27 = (namespace\__loadI64($l17 + 1528));
namespace\__storeI64($l17 + 1528, ((($l27 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN))) ? $l32 : $l27);
namespace\f145($l15, ($l17 + 288) & 0xFFFFFFFF);
if (($l49)) { goto B3003; }
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if (((((int)(($l32 === 0))) === 0))) { goto B3006; }
namespace\f45(1515031057, 1124);
namespace\__trap();
B3006:
namespace\__storeF64($l17 + 1544, $l9);
$l36 = 0;
F1712::run($l0, ($l17 + 1384) & 0xFFFFFFFF, $l32, $l10, $l11, $l12, $l8, $l9, $l30, (int)(($l22 !== 0)), $l37, ($l17 + 1544) & 0xFFFFFFFF, ($l17 + 1536) & 0xFFFFFFFF, ($l17 + 1528) & 0xFFFFFFFF, $l15);
namespace\__copy($__bloodpdfEngineM, $l65, $l64, 112);
$l22 = 1;
namespace\__storeI328($l17 + 1408, 1);
namespace\__copy($__bloodpdfEngineM, $l66, ($l17 + 1608) & 0xFFFFFFFF, 119);
goto B2968;
B3003:
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if (((((int)(($l21 === 0))) === 0))) { goto B2967; }
namespace\f45(1515031057, 1178);
namespace\__trap();
B2969:
$l22 = 0;
$l36 = 1;
if (($l49)) { continue 1; }
$l29 = (namespace\__loadF64($l17 + 1536));
if ((($l29 > $l3))) { goto B3032; }
if ((($l3 != $l3))) { goto B3032; }
if ((($l29 == $l3))) { goto B3039; }
$l29 = $l3;
goto B3032;
B3039:
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1];
B3032:
namespace\__storeF64($l17 + 1536, $l29);
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if (((((int)(($l32 === 0))) === 0))) { goto B3048; }
namespace\f45(1515031057, 1195);
namespace\__trap();
B3048:
namespace\__storeF64($l17 + 1544, $l9);
$l36 = 0;
F1712::run($l0, ($l17 + 1384) & 0xFFFFFFFF, $l32, $l10, $l11, $l12, $l8, $l9, $l30, (int)((($l42 & 255) !== 0)), $l37, ($l17 + 1544) & 0xFFFFFFFF, ($l17 + 1536) & 0xFFFFFFFF, ($l17 + 1528) & 0xFFFFFFFF, $l15);
namespace\__copy($__bloodpdfEngineM, $l65, $l64, 112);
$l22 = 1;
namespace\__storeI328($l17 + 1408, 1);
namespace\__copy($__bloodpdfEngineM, $l66, ($l17 + 1608) & 0xFFFFFFFF, 119);
B2968:
$l21 = 0;
$l69 = 0;
$l31 = 0.0;
$l2 = 0;
$l29 = $l9;
continue 1;
B2967:
$l36 = 1;
$l22 = 0;
$l31 = (namespace\__loadF64($l17 + 776));
goto B1130;
B1136:
if ((!(($l32 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1134; }
$t662 = namespace\__loadI64((((namespace\__loadI32($l17 + 1552)) + (((($l32 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
if (((($l21 ^ \PHP_INT_MIN) < ($t662 ^ \PHP_INT_MIN)))) { goto B1134; }
B1135:
$l19 = (namespace\__loadF64($l17 + 1544));
if ((($l29 > $l19))) { goto B3083; }
if ((($l19 != $l19))) { goto B3083; }
if ((($l29 == $l19))) { goto B3090; }
$l29 = $l19;
goto B3083;
B3090:
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1];
B3083:
$l19 = (namespace\__loadF64($l17 + 1536));
$l29 = $l29 - $l9;
if ((($l19 > $l29))) { goto B3098; }
if ((($l29 != $l29))) { goto B3098; }
if ((($l19 == $l29))) { goto B3106; }
$l19 = $l29;
goto B3098;
B3106:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B3098:
namespace\__storeF64($l17 + 1536, $l19);
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l32 === 0))) { goto B1133; }
namespace\__storeF64($l17 + 1544, $l9);
F1712::run($l0, ($l17 + 1384) & 0xFFFFFFFF, $l32, $l10, $l11, $l12, $l8, $l9, $l30, (int)((($l42 & 255) !== 0)), $l37, ($l17 + 1544) & 0xFFFFFFFF, ($l17 + 1536) & 0xFFFFFFFF, ($l17 + 1528) & 0xFFFFFFFF, $l15);
$l21 = 0;
$l7 = 0.0;
$l29 = $l9;
B1134:
$l19 = namespace\__u64tof($l32);
$l31 = ($l42 & 255) ? ($l5 - $l19) : $l19;
$l29 = $l7 + $l29;
if ((((namespace\__loadI328U($l17 + 1378)) !== 3))) { goto B1132; }
if ((($l32 === 0))) { goto B3130; }
$l19 = 0.0;
if (((((int)(((namespace\__loadF64($l17 + 1544)) > ($l29 + (0.1))))) === 0))) { goto B1131; }
B3130:
$l19 = (namespace\__loadF64($l17 + 1272)) - $l8;
goto B1131;
B1133:
namespace\f45(1515031057, 1290);
namespace\__trap();
B1132:
$l19 = (namespace\__loadF64($l17 + 784));
B1131:
$t680 = namespace\__loadF64($l17 + 1272);
$t681 = namespace\__loadF64($l17 + 1280);
F580::run($l0, ($l17 + 1272) & 0xFFFFFFFF, (($l8 + ($l38 * $l31)) + $l19) - $t680, $l29 - $t681);
$l19 = (namespace\__loadF64($l17 + 1536));
$l29 = $l35 + $l29;
$l35 = $l29 - $l9;
if ((($l19 > $l35))) { goto B3151; }
if ((($l35 != $l35))) { goto B3151; }
if ((($l19 == $l35))) { goto B3160; }
$l19 = $l35;
goto B3151;
B3160:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B3151:
namespace\__storeF64($l17 + 1536, $l19);
$l27 = (namespace\__loadI64($l17 + 1528));
namespace\__storeI64($l17 + 1528, ((($l27 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN))) ? $l32 : $l27);
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if (((((int)(($l21 === 0))) === 0))) { goto B3172; }
namespace\f45(1515031057, 1425);
namespace\__trap();
B3172:
$l31 = (namespace\__loadF64($l17 + 776));
namespace\f145($l15, ($l17 + 1272) & 0xFFFFFFFF);
$l36 = 1;
$l22 = 0;
B1130:
$l69 = $l70;
$l2 = 1;
continue 1;
}
B774:
namespace\f45(1515031057, 422);
namespace\__trap();
B773:
namespace\f45(1515031057, 390);
namespace\__trap();
B109:
$l29 = $l19;
B108:
$l38 = (namespace\__loadF64($l17 + 1576));
if ((($l32 !== 0))) { goto B3201; }
if (((((int)(($l38 >= (0.0)))) === 0))) { goto B3204; }
if ((($l38 != (0.0)))) { goto B3200; }
B3204:
$l38 = 0.0;
goto B3200;
B3201:
$l38 = (F450::run($l28, $l38));
B3200:
$l31 = $l35 + ($l31 + $l38);
$l28 = (namespace\__loadF64($l17 + 1592));
continue 1;
B107:
$l29 = $l19;
B106:
$l40 = (namespace\__loadI64((($l34 + 40) & 0xFFFFFFFF)));
$l32 = 0;
$l36 = ($l34 + 32) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l34 = ((namespace\__mul32((($l32 & 0xFFFFFFFF)), 112)) + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 === $l32))) { continue 3; }
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
$l33 = ((namespace\__loadI32($l36)) + $l34) & 0xFFFFFFFF;
$l37 = ($l34 + 112) & 0xFFFFFFFF;
$l34 = $l37;
$l35 = (namespace\__loadF64($l33));
if ((($l29 > $l35))) { continue 1; }
$l34 = $l37;
if ((($l35 != $l35))) { continue 1; }
break;
}
$l29 = (($l29 == $l35)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1]) : $l35;
continue 1;
}
break;
}
B73:
$__bloodpdfEngineG0 = ($l17 + 4064) & 0xFFFFFFFF;
return $l19;
}
}
