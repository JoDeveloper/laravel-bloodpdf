<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1686 {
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
$l79 = 0.0;
$l80 = 0.0;
$l81 = 0.0;
$l17 = ($__bloodpdfEngineG0 - 3872) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
namespace\__fill($__bloodpdfEngineM, ($l17 + 952) & 0xFFFFFFFF, 0, 208);
namespace\__fill($__bloodpdfEngineM, ($l17 + 601) & 0xFFFFFFFF, 0, 111);
namespace\__fill($__bloodpdfEngineM, ($l17 + 490) & 0xFFFFFFFF, 0, 111);
$l18 = (namespace\__loadI64($l1 + 8));
if (((((int)(($l18 === 0))) === 0))) { goto B73; }
$t2 = namespace\__loadI32($l1);
$t3 = namespace\__loadI64($l1 + 8);
$t4 = namespace\__loadI64($l1 + 16);
namespace\f153($t2, $t3, $t4);
$l19 = 0.0;
goto B72;
B73:
$l20 = (namespace\__loadI32($l0 + 256));
$l21 = (namespace\__loadI64($l0 + 264));
$l22 = (($l21 === 0)) ? 1298688 : $l20;
$l23 = ($l0 + 2000) & 0xFFFFFFFF;
$l24 = (namespace\__loadI64($l0 + 2136));
$l25 = (namespace\__loadI32($l0 + 2128));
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
$l33 = namespace\__mul32((($l32 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === $l32))) { goto B113; }
$l34 = ($l26 + $l33) & 0xFFFFFFFF;
$l35 = (namespace\__loadF64((($l34 + 24) & 0xFFFFFFFF)));
$l36 = ($l34 + 88) & 0xFFFFFFFF;
$t12 = namespace\__loadI32($l36);
F110::run(($l17 + 1480) & 0xFFFFFFFF, $t12, $l23);
$l37 = (namespace\__loadI32((($l34 + 84) & 0xFFFFFFFF)));
if ((!(($l37 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B110; }
$l27 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
$l37 = ($l20 + ((($l37 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l37 + 3087) & 0xFFFFFFFF))) === 0))) { goto B114; }
$l29 = 0.0;
$l38 = (namespace\__loadF64($l17 + 1480));
if (((((int)(($l38 >= (0.0)))) === 0))) { goto B139; }
$l29 = $l38;
if ((($l38 != (0.0)))) { goto B139; }
$l29 = 0.0;
B139:
$l35 = $l35 + $l29;
$l29 = (namespace\__loadF64($l17 + 1496));
if (((((int)(($l29 >= (0.0)))) === 0))) { goto B151; }
if ((($l29 != (0.0)))) { goto B150; }
B151:
$l29 = 0.0;
B150:
$l29 = $l35 + $l29;
$l30 = $l30 + $l29;
if (((((F1687::run($l34, $l20, $l21)) & 1) === 0))) { goto B163; }
if (((((int)(($l38 >= (0.0)))) === 0))) { goto B168; }
if ((($l38 != (0.0)))) { goto B167; }
B168:
$l38 = 0.0;
B167:
$t27 = F1688::run($l34, $l37, $l25, $l24);
$l29 = $l38 + $t27;
if ((($l19 > $l29))) { goto B106; }
if ((($l29 != $l29))) { goto B106; }
if ((($l19 != $l29))) { goto B105; }
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
goto B105;
B163:
$l33 = ($l33 + 104) & 0xFFFFFFFF;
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
B114:
if (((((F1689::run($l34, $l20, $l21)) & 1) === 0))) { goto B205; }
$l33 = (namespace\__loadI32($l36));
if ((!(($l33 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B111; }
$l39 = (namespace\__loadI64($l34 + 40));
if ((($l39 === 0))) { goto B112; }
$l33 = ($l25 + ((($l33 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t40 = namespace\__loadF64($l33 + 64);
$t41 = namespace\__loadF64($l33 + 32);
$l34 = (namespace\__loadI32($l34 + 32));
$t43 = namespace\__loadF64($l34 + 24);
$l29 = ($t40 + $t41) + $t43;
if ((($l19 > $l29))) { goto B217; }
if ((($l29 != $l29))) { goto B217; }
if ((($l19 == $l29))) { goto B229; }
$l19 = $l29;
goto B217;
B229:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B217:
$l37 = ($l34 + 24) & 0xFFFFFFFF;
$l40 = 0;
goto B204;
B205:
if ((($l19 > $l35))) { goto B108; }
if ((($l35 != $l35))) { goto B108; }
$l29 = $l35;
if ((($l19 != $l35))) { goto B107; }
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
goto B107;
B204:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l34 = ($l37 + (namespace\__mul32((($l40 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l39 === $l40))) { goto B108; }
$l40 = (\is_int($v64 = $l40 + 1) ? $v64 : namespace\__add64($l40, 1));
$l29 = (namespace\__loadF64($l34));
$l33 = ($l34 + 104) & 0xFFFFFFFF;
$l34 = $l33;
if ((($l19 > $l29))) { continue 1; }
$l34 = $l33;
if ((($l29 != $l29))) { continue 1; }
break;
}
$l19 = (($l19 == $l29)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1]) : $l29;
continue 1;
}
B113:
if ((($l31 > $l30))) { goto B274; }
if ((($l30 != $l30))) { goto B274; }
if ((($l31 == $l30))) { goto B279; }
$l31 = $l30;
goto B274;
B279:
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l30))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
B274:
if ((!(($l2 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B287; }
$l41 = ($l20 + ((($l2 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l42 = (namespace\__loadI328U($l41 + 3104));
if (($l14 & 1)) { goto B295; }
namespace\f508(($l17 + 48) & 0xFFFFFFFF, ($l41 + 1472) & 0xFFFFFFFF, $l7);
if ((((namespace\__loadI64($l17 + 48)) === 1))) { goto B294; }
B295:
$l43 = ($l41 + 3096) & 0xFFFFFFFF;
$l44 = 0;
$l45 = 0.0;
goto B293;
B294:
$l43 = ($l41 + 3096) & 0xFFFFFFFF;
$l44 = 1;
$t62 = namespace\__loadI328U((($l41 + 3037) & 0xFFFFFFFF));
$t63 = namespace\__loadI64($l17 + 56);
$l45 = (F1188::run($t62, \unpack('e', \pack('q', $t63))[1], $l3, $l4, $l5, $l6));
$l35 = $l45;
$l30 = $l45;
if (((namespace\__loadI328U($l41 + 3096)))) { goto B109; }
B293:
$l29 = (namespace\__fdiv($l31, (namespace\__u64tof($l10)))) + (0.01);
if ((($l19 > $l29))) { goto B320; }
if ((($l29 != $l29))) { goto B320; }
if ((($l19 == $l29))) { goto B326; }
$l19 = $l29;
goto B320;
B326:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B320:
$t70 = namespace\__loadI32($l0 + 3080);
$l46 = (namespace\__loadI64($l0 + 3088));
$l47 = (($l46 === 0)) ? 1298688 : $t70;
$l34 = ($l26 + 40) & 0xFFFFFFFF;
$l27 = $l18;
$l32 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B344; }
$l40 = (namespace\__loadI64($l34));
$l40 = namespace\__add64($l32, ((((1 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN))) ? $l40 : 1));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B343; }
namespace\f45(236085858, 11);
namespace\__trap();
B344:
$l27 = (\is_int($v64 = $l32 + 2) ? $v64 : namespace\__add64($l32, 2));
if (((($l27 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B356; }
$l48 = ((($l27 ^ \PHP_INT_MIN) < (512 ^ \PHP_INT_MIN))) ? $l27 : 512;
$l49 = ($l26 + 84) & 0xFFFFFFFF;
$l36 = ($l21 & 0xFFFFFFFF);
$l50 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === $l48))) { goto B355; }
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
$l33 = ($l49 + (namespace\__mul32((($l32 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l34 = $l33;
if ((($l18 === $l32))) { goto B390; }
$l20 = (namespace\__loadI32($l34));
if ((($l20 >= $l36))) { goto B389; }
$l33 = ($l34 + 104) & 0xFFFFFFFF;
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if (((namespace\__loadI328U((((($l22 + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3087) & 0xFFFFFFFF))))) { continue 1; }
break;
}
$l33 = ($l34 + 4294967212) & 0xFFFFFFFF;
$l38 = (namespace\__loadF64($l33 + 24));
$l34 = ($l33 + 88) & 0xFFFFFFFF;
$t83 = namespace\__loadI32($l34);
F110::run(($l17 + 1512) & 0xFFFFFFFF, $t83, $l23);
$l52 = (F587::run($l33, $l22, $l21, 0));
if (((($l37 & 1) === 0))) { goto B416; }
if (((((F586::run($l33, $l22, $l21, 0)) & 255) === 7))) { goto B420; }
if (((($l2 & 255) !== 7))) { goto B419; }
B420:
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1));
if ((($l51 === 0))) { goto B388; }
$l29 = 0.0;
goto B415;
B419:
$l37 = 1;
$t90 = namespace\__loadF64($l17 + 1512);
$l30 = (F413::run($l30, $t90));
goto B386;
B416:
if ((($l51 !== 1))) { goto B387; }
$l51 = 1;
B415:
$l30 = 0.0;
$l37 = 0;
$l31 = (namespace\__loadF64($l17 + 1512));
if (((((int)(($l31 >= (0.0)))) === 0))) { goto B386; }
if ((($l31 == (0.0)))) { goto B386; }
$l30 = $l31;
goto B386;
B390:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B355; }
if ((($l35 <= (0.0)))) { goto B355; }
$l19 = $l19 + $l35;
continue 2;
B389:
namespace\f48(1407021002, 24);
namespace\__trap();
B388:
namespace\f45(1407021002, 65);
namespace\__trap();
B387:
$l30 = 0.0;
$l37 = 0;
B386:
$l30 = $l29 + $l30;
$l29 = $l38 + $l30;
if (((((F1689::run($l33, $l22, $l21)) & 1) === 0))) { goto B474; }
if (((((int)(($l29 > $l28))) === 0))) { goto B474; }
$l34 = (namespace\__loadI32($l34));
if ((!(($l34 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B472; }
$l34 = ($l25 + ((($l34 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t103 = namespace\__loadF64($l34 + 48);
$t104 = namespace\__loadF64($l34 + 80);
$l6 = $t103 + $t104;
$t105 = namespace\__loadF64($l34 + 32);
$t106 = namespace\__loadF64($l34 + 64);
$l29 = $t105 + $t106;
if ((((namespace\__loadI328U($l33 + 102)) !== 6))) { goto B491; }
$l53 = (namespace\__loadI64($l33 + 40));
$l31 = 0.0;
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l34 = ((namespace\__mul32((($l27 & 0xFFFFFFFF)), 104)) + 102) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l53 === $l27))) { goto B502; }
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l2 = (namespace\__loadI32($l33 + 32));
$l20 = ($l2 + $l34) & 0xFFFFFFFF;
$l14 = ($l34 + 104) & 0xFFFFFFFF;
$l34 = $l14;
if ((((namespace\__loadI328U($l20)) !== 7))) { continue 1; }
break;
}
$t114 = namespace\__loadF64((((($l2 + $l14) & 0xFFFFFFFF) + 4294967090) & 0xFFFFFFFF) + 24);
$l31 = $l31 + $t114;
continue 1;
B502:
break;
}
$l29 = ($l30 + $l29) + $l31;
$l40 = 0;
$l54 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l34 = ((namespace\__mul32((($l54 & 0xFFFFFFFF)), 104)) + 102) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l53 === $l54))) { goto B530; }
$l20 = (namespace\__loadI32($l33 + 32));
$l2 = ($l20 + $l34) & 0xFFFFFFFF;
$l54 = (\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1));
$l34 = ($l34 + 104) & 0xFFFFFFFF;
$l20 = ((($l20 + $l34) & 0xFFFFFFFF) + 4294967090) & 0xFFFFFFFF;
$t118 = ((namespace\__loadI328U($l2)) + 4294967288) & 0xFFFFFFFF;
if ($t118 === 0) { goto B542; } elseif ($t118 === 1) { continue 1; } elseif ($t118 === 2) { goto B531; } else { continue 1; }
B542:
break;
}
$l55 = (namespace\__loadI64($l20 + 40));
$l56 = (\is_int($v64 = $l55 + $l40) ? $v64 : namespace\__add64($l55, $l40));
$l27 = 0;
$l34 = 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l39 = (\is_int($v64 = $l40 + $l27) ? $v64 : namespace\__add64($l40, $l27));
if ((($l55 !== $l27))) { goto B557; }
$l40 = $l56;
continue 2;
B557:
$l30 = (namespace\__loadF64((((namespace\__loadI32($l20 + 32)) + $l34) & 0xFFFFFFFF)));
if ((((($l37 | ((int)(($l39 !== 0)))) & 1) === 0))) { goto B566; }
$l38 = $l29 + $l30;
if (((((int)(($l38 > $l28))) === 0))) { goto B566; }
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1));
if ((($l51 === 0))) { goto B369; }
$l29 = $l38 - $l19;
$l35 = (($l35 < (0.0))) ? $l29 : ((($l29 < $l35)) ? $l29 : $l35);
$l29 = $l31;
B566:
if (((($l27 ^ $l40) === -1))) { goto B368; }
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l34 = ($l34 + 104) & 0xFFFFFFFF;
$l29 = $l30 + $l29;
$l37 = 1;
continue 1;
}
B531:
$l30 = (namespace\__loadF64($l20 + 24));
if ((((($l37 | ((int)(($l40 !== 0)))) & 1) === 0))) { goto B590; }
$l38 = $l29 + $l30;
if (((((int)(($l38 > $l28))) === 0))) { goto B590; }
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1));
if ((($l51 === 0))) { goto B367; }
$l29 = $l38 - $l19;
$l35 = (($l35 < (0.0))) ? $l29 : ((($l29 < $l35)) ? $l29 : $l35);
$l29 = $l31;
B590:
$l40 = (\is_int($v64 = $l40 + 1) ? $v64 : namespace\__add64($l40, 1));
if ((($l40 === 0))) { goto B366; }
$l29 = $l30 + $l29;
$l37 = 1;
continue 1;
B530:
break;
}
$l29 = $l6 + $l29;
goto B473;
B491:
F410::run(($l17 + 3544) & 0xFFFFFFFF, $l33, $l23, $l47, $l46);
$l29 = $l30 + $l29;
$l30 = (namespace\__loadF64($l17 + 3552));
$l40 = 0;
$l34 = 24;
$l54 = (namespace\__loadI64($l33 + 40));
$l27 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B473; }
$l20 = ((namespace\__loadI32($l33 + 32)) + $l34) & 0xFFFFFFFF;
$l31 = (namespace\__loadF64((($l20 + 4294967280) & 0xFFFFFFFF)));
$l30 = $l31 - $l30;
if (((((int)(($l30 >= (0.0)))) === 0))) { goto B629; }
if ((($l30 != (0.0)))) { goto B628; }
B629:
$l30 = 0.0;
B628:
$l39 = (\is_int($v64 = $l40 + 1) ? $v64 : namespace\__add64($l40, 1));
$l7 = (($l39 === $l54)) ? $l6 : (0.0);
$l38 = (namespace\__loadF64($l20));
$l29 = $l29 + ($l7 + ($l30 + $l38));
if ((((int)(($l40 === 0))) & ($l37 ^ 1))) { goto B647; }
if (((((int)(($l29 > $l28))) === 0))) { goto B647; }
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1));
if ((($l51 === 0))) { goto B365; }
$l29 = $l29 - $l19;
$l35 = (($l35 < (0.0))) ? $l29 : ((($l29 < $l35)) ? $l29 : $l35);
$l29 = $l7 + $l38;
B647:
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l34 = ($l34 + 104) & 0xFFFFFFFF;
$l30 = $l38 + $l31;
$l37 = 1;
$l40 = $l39;
continue 1;
}
B474:
$l34 = $l37 & ((int)(($l29 > $l28)));
$l37 = 1;
if ((($l34 !== 1))) { goto B473; }
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1));
if ((($l51 === 0))) { goto B364; }
$l29 = $l29 - $l19;
$l35 = (($l35 < (0.0))) ? $l29 : ((($l29 < $l35)) ? $l29 : $l35);
$l29 = $l38;
B473:
$l2 = $l52 & 255;
$l30 = (namespace\__loadF64($l17 + 1528));
continue 1;
B472:
break;
}
break;
}
namespace\f48(1407021002, 112);
namespace\__trap();
B369:
namespace\f45(1407021002, 222);
namespace\__trap();
B368:
namespace\f45(1407021002, 237);
namespace\__trap();
B367:
namespace\f45(1407021002, 288);
namespace\__trap();
B366:
namespace\f45(1407021002, 303);
namespace\__trap();
B365:
namespace\f45(1407021002, 414);
namespace\__trap();
B364:
namespace\f45(1407021002, 485);
namespace\__trap();
B356:
namespace\f45(236085858, 22);
namespace\__trap();
B355:
if (($l44)) { goto B711; }
$l35 = $l19;
$l30 = $l19;
goto B109;
B711:
if ((($l19 < $l45))) { goto B718; }
if ((($l45 != $l45))) { goto B718; }
if ((($l19 == $l45))) { goto B723; }
$l35 = $l45;
$l30 = $l45;
goto B109;
B723:
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) | (\unpack('q', \pack('e', $l19))[1]))))[1];
$l35 = $l45;
goto B109;
B718:
$l35 = $l45;
$l30 = $l19;
goto B109;
B343:
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l34 = ($l34 + 104) & 0xFFFFFFFF;
$l32 = $l40;
continue 1;
}
B287:
namespace\f48(1515031057, 202);
namespace\__trap();
B112:
namespace\f48(1515031057, 137);
namespace\__trap();
B111:
namespace\f48(1515031057, 121);
namespace\__trap();
B110:
namespace\f48(1515031057, 42);
namespace\__trap();
B109:
$l34 = ($l26 + 102) & 0xFFFFFFFF;
$l32 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l18 === $l32))) { goto B758; }
$l33 = (namespace\__loadI328U($l34));
$l34 = ($l34 + 104) & 0xFFFFFFFF;
if ((($l33 === 3))) { continue 1; }
break;
}
B758:
if ((($l18 !== $l32))) { goto B775; }
if ((($l44 === 0))) { goto B775; }
$l33 = (namespace\__loadI32($l41 + 3000));
$l34 = (namespace\__loadI32($l41 + 2996));
$l20 = (namespace\__loadI328U($l43));
$l54 = 0;
namespace\__zero24($l17 + 1456);
if (($l20 & (((int)(($l34 > 1))) | ((int)(($l33 > 1)))))) { goto B790; }
if ((($l34 > 2))) { goto B790; }
if ((($l33 <= 2))) { goto B774; }
B790:
$l55 = ((($l33 > 1)) ? $l33 : 1);
$l51 = ((($l34 > 1)) ? $l34 : 1);
$l37 = ($l26 + 24) & 0xFFFFFFFF;
$l30 = $l35 + (0.5);
$l39 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l39 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B805; }
$l30 = $l35;
goto B774;
B805:
$l27 = (\is_int($v64 = $l18 - $l39) ? $v64 : namespace\__sub64($l18, $l39));
$l34 = ($l37 + (namespace\__mul32((($l39 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l40 = (\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1));
$l20 = (int)(($l40 === 0));
$l32 = 0;
$l29 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l33 = (int)(($l27 === $l32));
if (($l33)) { goto B818; }
$t163 = namespace\__loadF64($l34);
$l29 = $l29 + $t163;
if ((($l32 === 0))) { goto B826; }
if ((($l29 <= $l30))) { goto B826; }
if (($l20)) { goto B772; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B826; }
$l53 = namespace\__sub64($l18, ((\is_int($v64 = $l39 + $l32) ? $v64 : namespace\__add64($l39, $l32))));
$l27 = $l32;
goto B817;
B826:
$l34 = ($l34 + 104) & 0xFFFFFFFF;
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
continue 1;
}
B818:
$l53 = 0;
if (($l20)) { goto B773; }
B817:
if ((!(($l51 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B848; }
if (($l33)) { goto B848; }
if ((!(($l53 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { goto B848; }
$l32 = (\is_int($v64 = $l55 - $l53) ? $v64 : namespace\__sub64($l55, $l53));
$l53 = (\is_int($v64 = $l27 - $l32) ? $v64 : namespace\__sub64($l27, $l32));
$l53 = ((($l51 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN))) ? $l53 : $l51;
$l27 = ((($l32 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))) ? (((($l53 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))) ? $l53 : $l27) : $l51;
B848:
$l54 = ((($l40 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l40 : $l54;
F813::run(($l17 + 1456) & 0xFFFFFFFF, $l27);
$l39 = (\is_int($v64 = $l27 + $l39) ? $v64 : namespace\__add64($l27, $l39));
continue 1;
}
B775:
namespace\__zero24($l17 + 1456);
B774:
namespace\__storeI328($l17 + 1320, 0);
namespace\__storeI64($l17 + 1440, 0);
namespace\__storeF64($l17 + 1448, $l9);
namespace\__storeI64($l17 + 1432, 0);
namespace\__storeI64($l17 + 1296, 0);
namespace\__storeI64($l17 + 1304, 0);
namespace\__storeI64($l17 + 1312, 0);
$l57 = ($l0 + 1752) & 0xFFFFFFFF;
$l58 = ($l0 + 3080) & 0xFFFFFFFF;
$l59 = $l30 + (0.5);
$l38 = $l11 + $l12;
$l5 = (namespace\__u64tof($l10)) + (-1.0);
$l60 = (namespace\__loadI328U($l43));
$l37 = $l44 & $l60;
$l61 = ((($l17 + 1320) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l52 = ((($l17 + 1512) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF;
$l33 = ((($l17 + 1512) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l25 = ((($l17 + 3648) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF;
$l34 = ((($l17 + 3648) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l62 = ((($l17 + 601) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l63 = ((($l17 + 490) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l20 = ($l17 + 96) & 0xFFFFFFFF;
$l64 = ((($l17 + 379) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l65 = ((($l17 + 1512) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l66 = (($l17 + 1320) & 0xFFFFFFFF) | 1;
$l67 = ((($l17 + 952) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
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
if (($l22 & 1)) { goto B917; }
if ((!(($l54 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B916; }
B917:
if ((($l14 === 4096))) { goto B924; }
namespace\__storeI328($l17 + 1320, 0);
if (($l36 & 1)) { goto B923; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 168) & 0xFFFFFFFF, $l61, 104);
goto B912;
B924:
if (((($l22 & 1) === 0))) { goto B933; }
F571::run(($l17 + 1320) & 0xFFFFFFFF);
B933:
namespace\f153($l26, $l18, $l48);
if (((((int)(((namespace\__loadI64($l17 + 1472)) === 0))) === 0))) { goto B915; }
goto B914;
B923:
if (((($l54 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B913; }
namespace\f48(1515031057, 549);
namespace\__trap();
B916:
namespace\f153($l26, $l18, $l48);
if ((((namespace\__loadI64($l17 + 1472)) === 0))) { goto B914; }
B915:
namespace\f85((namespace\__loadI6432U($l17 + 1456)));
B914:
$l34 = 64;
$l33 = (int)((($l42 & 255) !== 0));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l27 = (namespace\__loadI64($l17 + 1304));
if ((($l27 === 0))) { goto B959; }
if (($l37)) { goto B969; }
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l32 === 0))) { goto B967; }
if ((!(($l32 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B959; }
if (($l34)) { goto B968; }
goto B959;
B969:
if ((($l34 === 0))) { goto B959; }
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l32 === 0))) { goto B960; }
B968:
namespace\__storeF64($l17 + 1448, $l9);
F1690::run($l0, ($l17 + 1296) & 0xFFFFFFFF, $l32, $l10, $l11, $l12, $l8, $l9, $l30, $l33, $l37, ($l17 + 1448) & 0xFFFFFFFF, ($l17 + 1440) & 0xFFFFFFFF, ($l17 + 1432) & 0xFFFFFFFF, $l15);
$l34 = ($l34 + 4294967295) & 0xFFFFFFFF;
continue 1;
B967:
break;
}
namespace\f45(1515031057, 1447);
namespace\__trap();
B960:
namespace\f45(1515031057, 1462);
namespace\__trap();
B959:
$t193 = namespace\__loadI32($l17 + 1296);
$t194 = namespace\__loadI64($l17 + 1312);
namespace\f153($t193, $l27, $t194);
if (((($l2 & ((int)(($l31 > (0.0))))) !== 1))) { goto B1003; }
$l29 = $l31 + ($l29 - $l9);
if ((((namespace\__loadI64($l17 + 1432)) === 0))) { goto B1007; }
if (((((int)(($l30 > (0.0)))) === 0))) { goto B1007; }
if ((($l30 < $l29))) { goto B1013; }
if ((($l29 != $l29))) { goto B1013; }
if ((($l30 != $l29))) { goto B1007; }
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) | (\unpack('q', \pack('e', $l30))[1]))))[1];
goto B1007;
B1013:
$l29 = $l30;
B1007:
$l30 = (namespace\__loadF64($l17 + 1440));
if ((($l30 > $l29))) { goto B1025; }
if ((($l29 != $l29))) { goto B1025; }
if ((($l30 == $l29))) { goto B1032; }
$l30 = $l29;
goto B1025;
B1032:
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l30))[1]))))[1];
B1025:
namespace\__storeF64($l17 + 1440, $l30);
B1003:
$l19 = (namespace\__loadF64($l17 + 1440));
$l29 = $l19;
if ((($l44 === 0))) { goto B1045; }
$l29 = $l19;
if (((($l60 & 1) === 0))) { goto B1045; }
$l29 = $l19;
if ((($l19 > $l45))) { goto B1045; }
$l29 = $l19;
if ((($l45 != $l45))) { goto B1045; }
if ((($l19 == $l45))) { goto B1057; }
$l29 = $l45;
goto B1045;
B1057:
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B1045:
$l27 = (namespace\__loadI64($l17 + 1432));
if ((($l27 === 0))) { goto B72; }
if (((((int)(($l29 > (0.0)))) === 0))) { goto B72; }
$l30 = $l12 * (0.5);
$l35 = $l9 + $l29;
$l32 = 0;
$l33 = $l42 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === $l32))) { goto B72; }
$l29 = namespace\__u64tof($l32);
if ((($l33 === 0))) { goto B1081; }
$l29 = ($l8 + ($l38 * ($l5 - $l29))) - $l30;
goto B1080;
B1081:
$l29 = $l30 + ($l11 + ($l8 + ($l38 * $l29)));
B1080:
$l34 = (namespace\f74($l16, 24, 3030062115));
namespace\__storeF64($l34 + 16, $l35);
namespace\__storeF64($l34 + 8, $l9);
namespace\__storeF64($l34, $l29);
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
continue 1;
}
B913:
F632::run(($l17 + 1512) & 0xFFFFFFFF, 0, 0);
if ((($l48 !== 0))) { goto B1099; }
namespace\__store24($l17 + 3544, 0, $l18, $l26);
namespace\f474(($l17 + 3544) & 0xFFFFFFFF, $l18, $l18, 3030062115);
$l48 = (namespace\__loadI64($l17 + 3560));
$l18 = (namespace\__loadI64($l17 + 3552));
$l26 = (namespace\__loadI32($l17 + 3544));
B1099:
$l22 = ($l26 + (namespace\__mul32((($l54 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l17 + 168) & 0xFFFFFFFF, $l22, 104);
namespace\__copy($__bloodpdfEngineM, $l22, ($l17 + 1512) & 0xFFFFFFFF, 104);
$l54 = (\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1));
B912:
namespace\__copy($__bloodpdfEngineM, ($l17 + 1192) & 0xFFFFFFFF, ($l17 + 168) & 0xFFFFFFFF, 104);
$l27 = (namespace\__loadI64($l0 + 264));
$l36 = (namespace\__loadI32($l17 + 1276));
if ((!(($l36 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1145; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l22 = (namespace\__loadI32($l0 + 256));
$l36 = ($l22 + ((($l36 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l36 + 3087)) === 0))) { goto B1153; }
$l19 = (namespace\__loadF64($l17 + 1216));
$t229 = namespace\__loadI32($l17 + 1280);
F110::run(($l17 + 1160) & 0xFFFFFFFF, $t229, $l23);
if (((($l2 & 1) === 0))) { goto B1165; }
$l35 = 0.0;
$l28 = 0.0;
if (((((int)(($l31 >= (0.0)))) === 0))) { goto B1170; }
$l28 = $l31;
if ((($l31 != (0.0)))) { goto B1170; }
$l28 = 0.0;
B1170:
$l6 = (namespace\__loadF64($l17 + 1160));
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B1178; }
$l35 = $l6;
if ((($l6 != (0.0)))) { goto B1178; }
$l35 = 0.0;
B1178:
$l35 = $l28 + $l35;
goto B1164;
B1165:
$l35 = 0.0;
$l6 = (namespace\__loadF64($l17 + 1160));
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B1164; }
if ((($l6 == (0.0)))) { goto B1164; }
$l35 = $l6;
B1164:
$l49 = $l2;
if (($l37)) { goto B1201; }
$l40 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l40 === 0))) { goto B1144; }
$l49 = ((int)((($l40 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) & $l2;
B1201:
$l7 = $l19;
$l22 = (F1687::run(($l17 + 168) & 0xFFFFFFFF, $l22, $l27));
if (((($l22 & 1) === 0))) { goto B1210; }
$t243 = namespace\__loadI32($l0 + 2128);
$t244 = namespace\__loadI64($l0 + 2136);
$l7 = (F1688::run(($l17 + 168) & 0xFFFFFFFF, $l36, $t243, $t244));
B1210:
$l28 = ($l30 - ($l29 - $l9)) - $l35;
if (((($l49 & ((int)(($l7 > ($l28 + (0.5)))))) !== 1))) { goto B1220; }
$l35 = (namespace\__loadF64($l17 + 1448));
if ((($l29 > $l35))) { goto B1224; }
if ((($l35 != $l35))) { goto B1224; }
if ((($l29 == $l35))) { goto B1231; }
$l29 = $l35;
goto B1224;
B1231:
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1];
B1224:
$l35 = (namespace\__loadF64($l17 + 1440));
$l29 = $l29 - $l9;
if ((($l35 > $l29))) { goto B1239; }
if ((($l29 != $l29))) { goto B1239; }
if ((($l35 == $l29))) { goto B1247; }
$l35 = $l29;
goto B1239;
B1247:
$l35 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l35))[1]))))[1];
B1239:
namespace\__storeF64($l17 + 1440, $l35);
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l32 === 0))) { goto B1143; }
namespace\__storeF64($l17 + 1448, $l9);
$l31 = 0.0;
$l35 = 0.0;
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B1262; }
$l35 = $l6;
if ((($l6 != (0.0)))) { goto B1262; }
$l35 = 0.0;
B1262:
$l69 = 0;
F1690::run($l0, ($l17 + 1296) & 0xFFFFFFFF, $l32, $l10, $l11, $l12, $l8, $l9, $l30, (int)((($l42 & 255) !== 0)), $l37, ($l17 + 1448) & 0xFFFFFFFF, ($l17 + 1440) & 0xFFFFFFFF, ($l17 + 1432) & 0xFFFFFFFF, $l15);
$l28 = $l30 - $l35;
$l21 = 0;
$l2 = 0;
$l29 = $l9;
B1220:
if (($l37)) { goto B1277; }
$l27 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l27 === 0))) { goto B1142; }
$l22 = $l22 & ((int)((($l27 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))));
B1277:
$l6 = namespace\__u64tof($l32);
$l6 = ($l42 & 255) ? ($l5 - $l6) : $l6;
$l35 = $l35 + $l29;
if (((($l22 & 1) === 0))) { goto B1289; }
if (((((int)(($l28 > (0.5)))) === 0))) { goto B1289; }
$l4 = $l28 + (0.5);
if (((((int)(($l19 > $l4))) === 0))) { goto B1289; }
if (((((int)(($l4 >= $l7))) === 0))) { goto B1289; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, ($l17 + 168) & 0xFFFFFFFF, 104);
F1691::run(($l17 + 952) & 0xFFFFFFFF, $l0, ($l17 + 1512) & 0xFFFFFFFF, $l28);
namespace\__copy($__bloodpdfEngineM, ($l17 + 848) & 0xFFFFFFFF, ($l17 + 952) & 0xFFFFFFFF, 104);
namespace\__fill($__bloodpdfEngineM, ($l17 + 952) & 0xFFFFFFFF, 0, 104);
namespace\__copy($__bloodpdfEngineM, ($l17 + 744) & 0xFFFFFFFF, $l67, 104);
namespace\__fill($__bloodpdfEngineM, $l67, 0, 104);
$l19 = (namespace\__loadF64($l17 + 848));
$t265 = namespace\__loadF64($l17 + 856);
F112::run($l0, ($l17 + 848) & 0xFFFFFFFF, (($l8 + ($l38 * $l6)) + ($l19 - $l8)) - $l19, $l35 - $t265);
$l19 = (namespace\__loadF64($l17 + 1448));
$t267 = namespace\__loadF64($l17 + 872);
$l35 = $l35 + $t267;
if ((($l19 > $l35))) { goto B1309; }
if ((($l35 != $l35))) { goto B1309; }
if ((($l19 == $l35))) { goto B1318; }
$l19 = $l35;
goto B1309;
B1318:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B1309:
namespace\__storeF64($l17 + 1448, $l19);
$l28 = (namespace\__loadF64($l17 + 1440));
$l35 = $l19 - $l9;
if ((($l28 > $l35))) { goto B1327; }
if ((($l35 != $l35))) { goto B1327; }
if ((($l28 == $l35))) { goto B1335; }
$l28 = $l35;
goto B1327;
B1335:
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B1327:
namespace\__storeF64($l17 + 1440, $l28);
$l27 = (namespace\__loadI64($l17 + 1432));
namespace\__storeI64($l17 + 1432, ((($l27 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN))) ? $l32 : $l27);
namespace\f113($l15, ($l17 + 848) & 0xFFFFFFFF);
namespace\f113(($l17 + 1296) & 0xFFFFFFFF, ($l17 + 744) & 0xFFFFFFFF);
goto B1288;
B1289:
$l28 = (namespace\__loadF64($l17 + 1192));
$t277 = namespace\__loadF64($l17 + 1200);
F112::run($l0, ($l17 + 1192) & 0xFFFFFFFF, (($l8 + ($l38 * $l6)) + ($l28 - $l8)) - $l28, $l35 - $t277);
$l28 = $l19 + $l35;
$l19 = (namespace\__loadF64($l17 + 1176));
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B1357; }
if ((($l19 != (0.0)))) { goto B1356; }
B1357:
$l19 = 0.0;
B1356:
$l35 = (namespace\__loadF64($l17 + 1448));
$l19 = $l28 + $l19;
if ((($l35 > $l19))) { goto B1367; }
if ((($l19 != $l19))) { goto B1367; }
if ((($l35 == $l19))) { goto B1375; }
$l35 = $l19;
goto B1367;
B1375:
$l35 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l35))[1]))))[1];
B1367:
namespace\__storeF64($l17 + 1448, $l35);
$l19 = (namespace\__loadF64($l17 + 1440));
$l35 = $l35 - $l9;
if ((($l19 > $l35))) { goto B1384; }
if ((($l35 != $l35))) { goto B1384; }
if ((($l19 == $l35))) { goto B1392; }
$l19 = $l35;
goto B1384;
B1392:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B1384:
namespace\__storeF64($l17 + 1440, $l19);
$l27 = (namespace\__loadI64($l17 + 1432));
namespace\__storeI64($l17 + 1432, ((($l27 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN))) ? $l32 : $l27);
namespace\f113($l15, ($l17 + 1192) & 0xFFFFFFFF);
B1288:
$l22 = 0;
$l36 = 1;
continue 1;
B1153:
if ((((namespace\__loadI328U($l36 + 3088)) === 0))) { goto B1410; }
$l35 = (namespace\__loadF64($l17 + 1448));
if (((((int)(($l35 > $l29))) === 0))) { goto B1410; }
$l29 = $l35;
B1410:
$l36 = (F586::run(($l17 + 168) & 0xFFFFFFFF, $l22, $l27, 0));
$l22 = (F587::run(($l17 + 168) & 0xFFFFFFFF, $l22, $l27, 0));
$l35 = (namespace\__loadF64($l17 + 1216));
$t297 = namespace\__loadI32($l17 + 1280);
F110::run(($l17 + 712) & 0xFFFFFFFF, $t297, $l23);
$l70 = $l22 & 255;
if (($l2 & 1)) { goto B1437; }
$l2 = 0;
$l7 = 0.0;
if ((($l68 === 0))) { goto B1436; }
if ((($l32 !== 0))) { goto B1436; }
$l7 = 0.0;
$l32 = 0;
$l19 = (namespace\__loadF64($l17 + 712));
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B1436; }
if ((($l19 == (0.0)))) { goto B1436; }
$l7 = $l19;
goto B1436;
B1437:
$l19 = (namespace\__loadF64($l17 + 712));
$l7 = (F413::run($l31, $l19));
if (($l37)) { goto B1461; }
$l27 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l27 === 0))) { goto B1141; }
if (((($l27 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1461; }
$l22 = (int)(($l27 === 0));
$l3 = $l29 - $l9;
$l28 = ($l30 - $l3) - $l7;
$l2 = 1;
goto B1435;
B1461:
if (((($l36 & 255) === 7))) { goto B1475; }
$l2 = 1;
if (((($l69 & 255) !== 7))) { goto B1436; }
B1475:
$l29 = $l29 - $l9;
if (((((int)(($l31 >= (0.0)))) === 0))) { goto B1484; }
if ((($l31 != (0.0)))) { goto B1483; }
B1484:
$l31 = 0.0;
B1483:
$l28 = (namespace\__loadF64($l17 + 1440));
$l29 = $l29 + $l31;
if ((($l28 > $l29))) { goto B1492; }
if ((($l29 != $l29))) { goto B1492; }
if ((($l28 == $l29))) { goto B1500; }
$l28 = $l29;
goto B1492;
B1500:
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B1492:
namespace\__storeF64($l17 + 1440, $l28);
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l32 === 0))) { goto B1140; }
namespace\__storeF64($l17 + 1448, $l9);
$l31 = 0.0;
$l7 = 0.0;
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B1515; }
$l7 = $l19;
if ((($l19 != (0.0)))) { goto B1515; }
$l7 = 0.0;
B1515:
$l69 = 0;
F1690::run($l0, ($l17 + 1296) & 0xFFFFFFFF, $l32, $l10, $l11, $l12, $l8, $l9, $l30, (int)((($l42 & 255) !== 0)), $l37, ($l17 + 1448) & 0xFFFFFFFF, ($l17 + 1440) & 0xFFFFFFFF, ($l17 + 1432) & 0xFFFFFFFF, $l15);
$l21 = 0;
$l2 = 0;
$l29 = $l9;
B1436:
$l3 = $l29 - $l9;
$l28 = ($l30 - $l3) - $l7;
if (($l37)) { goto B1434; }
$l27 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
$l22 = (int)(($l27 === 0));
B1435:
if (($l22 & 1)) { goto B1139; }
if ((!(($l27 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1538; }
if ((($l35 > ($l28 + (0.5))))) { goto B1433; }
B1538:
$l27 = (namespace\__loadI64($l17 + 1464));
if ((($l27 === 0))) { goto B1432; }
goto B1126;
B1434:
if (((((int)(($l35 > ($l28 + (0.5))))) === 0))) { goto B1431; }
B1433:
$l71 = (namespace\__loadI32($l0 + 256));
$l50 = (namespace\__loadI64($l0 + 264));
if (((((F1689::run(($l17 + 168) & 0xFFFFFFFF, (($l50 === 0)) ? 1298688 : $l71, $l50)) & 1) === 0))) { goto B1553; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 168) & 0xFFFFFFFF, 104);
if ((((namespace\__loadI328U($l17 + 166)) !== 6))) { goto B1563; }
$l72 = (namespace\__loadI32($l17 + 148));
if ((!(($l72 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B1138; }
$l73 = 0.0;
$l19 = 0.0;
$l22 = ($l71 + ((($l72 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l74 = (namespace\__loadI328U((($l22 + 3079) & 0xFFFFFFFF)));
if (($l74)) { goto B1573; }
$l19 = (namespace\__loadF64((($l22 + 2912) & 0xFFFFFFFF)));
B1573:
$l75 = (namespace\__loadI32($l17 + 96));
$l27 = 0;
namespace\__storeI64($l20, 0);
$l51 = (namespace\__loadI64($l17 + 104));
namespace\__storeI64($l20 + 8, 0);
$l53 = (namespace\__loadI64($l17 + 112));
namespace\__storeI64($l20 + 16, 0);
namespace\__storeI64($l17 + 3848, 0);
namespace\__storeI64($l17 + 3856, 0);
namespace\__storeI64($l17 + 3864, 0);
namespace\__storeI64($l17 + 3824, 0);
namespace\__storeI64($l17 + 3832, 0);
namespace\__storeI64($l17 + 3840, 0);
namespace\__storeI64($l17 + 3800, 0);
namespace\__storeI64($l17 + 3808, 0);
namespace\__storeI64($l17 + 3816, 0);
namespace\__zero24($l17 + 3776);
namespace\__zero24($l17 + 3752);
$l76 = 4294967295;
$l4 = 0.0;
$l77 = (namespace\__loadI32($l17 + 152));
$l78 = $l77;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = ($l75 + (namespace\__mul32((($l27 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l51 === $l27))) { goto B1615; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3648) & 0xFFFFFFFF, $l22, 104);
if ((($l53 !== 0))) { goto B1621; }
F329::run(($l17 + 3648) & 0xFFFFFFFF);
B1621:
$l55 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l41 = (namespace\__loadI328U($l17 + 3751));
$l1 = (namespace\__loadI32($l17 + 3740));
$l47 = (namespace\__loadI32($l17 + 3736));
$l36 = (namespace\__loadI32($l17 + 3732));
$l40 = (namespace\__loadI64($l17 + 3696));
$l39 = (namespace\__loadI64($l17 + 3688));
$l13 = (namespace\__loadI32($l17 + 3684));
$l49 = (namespace\__loadI32($l17 + 3680));
$l35 = (namespace\__loadF64($l17 + 3672));
$l43 = (namespace\__loadI328U($l17 + 3750));
$t354 = ($l43 + 4294967289) & 0xFFFFFFFF;
if ($t354 === 0) { goto B1651; } elseif ($t354 === 1) { goto B1649; } elseif ($t354 === 2) { goto B1650; } elseif ($t354 === 3) { goto B1648; } else { goto B1647; }
B1651:
namespace\__storeI64($l33, (namespace\__loadI64($l34)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l34 + 8)));
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l34 + 16)));
namespace\__storeI32($l33 + 24, (namespace\__loadI32($l34 + 24)));
namespace\__storeI64($l17 + 1528, (namespace\__loadI64($l17 + 3664)));
namespace\__storeI64($l17 + 1520, (namespace\__loadI64($l17 + 3656)));
namespace\__storeI64($l17 + 1512, (namespace\__loadI64($l17 + 3648)));
namespace\__storeI64($l17 + 1560, $l40);
namespace\__storeI64($l17 + 1552, $l39);
namespace\__storeI32($l17 + 1548, $l13);
namespace\__storeI32($l17 + 1544, $l49);
namespace\__storeF64($l17 + 1536, $l35);
namespace\__storeI32($l52, (namespace\__loadI32($l25)));
namespace\__storeI3216($l52 + 4, (namespace\__loadI3216U($l25 + 4)));
namespace\__storeI32($l17 + 1604, $l1);
namespace\__storeI32($l17 + 1600, $l47);
namespace\__storeI32($l17 + 1596, $l36);
namespace\__storeI328($l17 + 1615, $l41);
namespace\__storeI328($l17 + 1614, 7);
$l4 = $l4 + ($l19 + $l35);
namespace\f113(($l17 + 3800) & 0xFFFFFFFF, ($l17 + 1512) & 0xFFFFFFFF);
$l27 = $l55;
continue 2;
B1650:
namespace\__storeI64($l33, (namespace\__loadI64($l34)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l34 + 8)));
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l34 + 16)));
namespace\__storeI32($l33 + 24, (namespace\__loadI32($l34 + 24)));
namespace\__storeI64($l17 + 1528, (namespace\__loadI64($l17 + 3664)));
namespace\__storeI64($l17 + 1520, (namespace\__loadI64($l17 + 3656)));
namespace\__storeI64($l17 + 1512, (namespace\__loadI64($l17 + 3648)));
namespace\__storeI64($l17 + 1560, $l40);
namespace\__storeI64($l17 + 1552, $l39);
namespace\__storeI32($l17 + 1548, $l13);
namespace\__storeI32($l17 + 1544, $l49);
namespace\__storeF64($l17 + 1536, $l35);
namespace\__storeI32($l52, (namespace\__loadI32($l25)));
namespace\__storeI3216($l52 + 4, (namespace\__loadI3216U($l25 + 4)));
namespace\__storeI32($l17 + 1604, $l1);
namespace\__storeI32($l17 + 1600, $l47);
namespace\__storeI32($l17 + 1596, $l36);
namespace\__storeI328($l17 + 1615, $l41);
namespace\__storeI328($l17 + 1614, 9);
namespace\f113(($l17 + 3776) & 0xFFFFFFFF, ($l17 + 1512) & 0xFFFFFFFF);
goto B1646;
B1649:
namespace\f473(0, 0, 0);
$l27 = $l39;
$l22 = $l49;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B1724; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3544) & 0xFFFFFFFF, $l22, 104);
if ((($l40 !== 0))) { goto B1730; }
F329::run(($l17 + 3544) & 0xFFFFFFFF);
B1730:
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
namespace\f113(($l17 + 3752) & 0xFFFFFFFF, ($l17 + 3544) & 0xFFFFFFFF);
continue 1;
}
B1724:
$l27 = (namespace\__loadI64(0 + 1298456));
$l56 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l56 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l56 + 1) ? $v64 : namespace\__add64($l56, 1)))) | ($l27 & -4294967296));
namespace\f153($l49, ($l49) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1298456, $l27);
$l76 = (($l76 === 4294967295)) ? $l1 : $l76;
$l27 = $l55;
$l78 = $l47;
$l72 = $l36;
continue 2;
B1648:
namespace\__storeI64($l33, (namespace\__loadI64($l34)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l34 + 8)));
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l34 + 16)));
namespace\__storeI32($l33 + 24, (namespace\__loadI32($l34 + 24)));
namespace\__storeI64($l17 + 1528, (namespace\__loadI64($l17 + 3664)));
namespace\__storeI64($l17 + 1520, (namespace\__loadI64($l17 + 3656)));
namespace\__storeI64($l17 + 1512, (namespace\__loadI64($l17 + 3648)));
namespace\__storeI64($l17 + 1560, $l40);
namespace\__storeI64($l17 + 1552, $l39);
namespace\__storeI32($l17 + 1548, $l13);
namespace\__storeI32($l17 + 1544, $l49);
namespace\__storeF64($l17 + 1536, $l35);
namespace\__storeI32($l52, (namespace\__loadI32($l25)));
namespace\__storeI3216($l52 + 4, (namespace\__loadI3216U($l25 + 4)));
namespace\__storeI32($l17 + 1604, $l1);
namespace\__storeI32($l17 + 1600, $l47);
namespace\__storeI32($l17 + 1596, $l36);
namespace\__storeI328($l17 + 1615, $l41);
namespace\__storeI328($l17 + 1614, 10);
namespace\f113(($l17 + 3752) & 0xFFFFFFFF, ($l17 + 1512) & 0xFFFFFFFF);
goto B1646;
B1647:
if ((!(($l36 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B1137; }
if ((((namespace\__loadI328U((((($l71 + ((($l36 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3094) & 0xFFFFFFFF))) === 0))) { goto B1645; }
namespace\__storeI64($l33, (namespace\__loadI64($l34)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l34 + 8)));
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l34 + 16)));
namespace\__storeI32($l33 + 24, (namespace\__loadI32($l34 + 24)));
namespace\__storeI64($l17 + 1528, (namespace\__loadI64($l17 + 3664)));
namespace\__storeI64($l17 + 1520, (namespace\__loadI64($l17 + 3656)));
namespace\__storeI64($l17 + 1512, (namespace\__loadI64($l17 + 3648)));
namespace\__storeI64($l17 + 1560, $l40);
namespace\__storeI64($l17 + 1552, $l39);
namespace\__storeI32($l17 + 1548, $l13);
namespace\__storeI32($l17 + 1544, $l49);
namespace\__storeF64($l17 + 1536, $l35);
namespace\__storeI32($l52, (namespace\__loadI32($l25)));
namespace\__storeI3216($l52 + 4, (namespace\__loadI3216U($l25 + 4)));
namespace\__storeI32($l17 + 1604, $l1);
namespace\__storeI32($l17 + 1600, $l47);
namespace\__storeI32($l17 + 1596, $l36);
namespace\__storeI328($l17 + 1614, $l43);
namespace\__storeI328($l17 + 1615, $l41);
namespace\f113(($l17 + 3824) & 0xFFFFFFFF, ($l17 + 1512) & 0xFFFFFFFF);
B1646:
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
B1645:
break;
}
namespace\__storeI64($l33, (namespace\__loadI64($l34)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l34 + 8)));
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l34 + 16)));
namespace\__storeI32($l33 + 24, (namespace\__loadI32($l34 + 24)));
namespace\__storeI64($l17 + 1528, (namespace\__loadI64($l17 + 3664)));
namespace\__storeI64($l17 + 1520, (namespace\__loadI64($l17 + 3656)));
namespace\__storeI64($l17 + 1512, (namespace\__loadI64($l17 + 3648)));
namespace\__storeI64($l17 + 1560, $l40);
namespace\__storeI64($l17 + 1552, $l39);
namespace\__storeI32($l17 + 1548, $l13);
namespace\__storeI32($l17 + 1544, $l49);
namespace\__storeF64($l17 + 1536, $l35);
namespace\__storeI32($l52, (namespace\__loadI32($l25)));
namespace\__storeI3216($l52 + 4, (namespace\__loadI3216U($l25 + 4)));
namespace\__storeI32($l17 + 1604, $l1);
namespace\__storeI32($l17 + 1600, $l47);
namespace\__storeI32($l17 + 1596, $l36);
namespace\__storeI328($l17 + 1614, $l43);
namespace\__storeI328($l17 + 1615, $l41);
$l73 = $l73 + $l35;
namespace\f113(($l17 + 3848) & 0xFFFFFFFF, ($l17 + 1512) & 0xFFFFFFFF);
$l27 = $l55;
continue 1;
B1615:
break;
}
$l27 = (namespace\__loadI64(0 + 1298456));
$l40 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l40 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l40 + 1) ? $v64 : namespace\__add64($l40, 1)))) | ($l27 & -4294967296));
namespace\f153($l75, ($l75) ? ((($l53 === 0)) ? $l51 : 0) : $l51, $l53);
namespace\__storeI6432(0 + 1298456, $l27);
$l40 = (namespace\__loadI64($l17 + 3760));
if ((((1 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B1866; }
$l40 = (namespace\__loadI64($l17 + 3864));
$l39 = (namespace\__loadI64($l17 + 3856));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3848));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B1879; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, $l22, 104);
namespace\f113($l20, ($l17 + 1512) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
B1879:
$l27 = (namespace\__loadI64(0 + 1298456));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f153($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1298456, $l27);
$l40 = (namespace\__loadI64($l17 + 3816));
$l39 = (namespace\__loadI64($l17 + 3808));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3800));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B1905; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3440) & 0xFFFFFFFF, $l22, 104);
namespace\f113($l20, ($l17 + 3440) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
B1905:
$l27 = (namespace\__loadI64(0 + 1298456));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f153($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1298456, $l27);
namespace\__storeF64($l17 + 2344, (namespace\__loadF64($l17 + 88)));
namespace\__storeF64($l17 + 2336, (namespace\__loadF64($l17 + 80)));
namespace\__storeF64($l17 + 2328, (namespace\__loadF64($l17 + 72)));
namespace\__storeF64($l17 + 2320, (namespace\__loadF64($l17 + 64)));
F145::run(($l17 + 3336) & 0xFFFFFFFF, 8, ($l17 + 2320) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3752) & 0xFFFFFFFF);
namespace\__storeI32($l17 + 3428, $l76);
namespace\f113($l20, ($l17 + 3336) & 0xFFFFFFFF);
$l40 = (namespace\__loadI64($l17 + 3792));
$l39 = (namespace\__loadI64($l17 + 3784));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3776));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B1942; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3232) & 0xFFFFFFFF, $l22, 104);
namespace\f113($l20, ($l17 + 3232) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
B1942:
$l27 = (namespace\__loadI64(0 + 1298456));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f153($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1298456, $l27);
$l40 = (namespace\__loadI64($l17 + 3840));
$l39 = (namespace\__loadI64($l17 + 3832));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3824));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B1562; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3128) & 0xFFFFFFFF, $l22, 104);
namespace\f113($l20, ($l17 + 3128) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
B1866:
$t432 = namespace\__loadI64($l0 + 2136);
if ((!(($l77 ^ \PHP_INT_MIN) < ($t432 ^ \PHP_INT_MIN)))) { goto B1136; }
$l36 = ((namespace\__loadI32($l0 + 2128)) + ((($l77 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t435 = namespace\__loadF64($l36 + 32);
$t436 = namespace\__loadF64($l36 + 64);
$l79 = $t435 + $t436;
$l35 = $l4 + ($l19 + ($l73 + $l79));
$l49 = (namespace\__loadI32($l17 + 3752));
$l22 = ($l49 + 24) & 0xFFFFFFFF;
$l6 = $l28 + (0.5);
$l80 = (namespace\__loadF64($l36 + 80));
$l81 = (namespace\__loadF64($l36 + 48));
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 !== $l27))) { goto B1999; }
$l27 = $l40;
goto B1129;
B1999:
$l28 = (namespace\__loadF64($l22));
if (((((int)((($l35 + $l28) <= $l6))) === 0))) { goto B1129; }
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l35 = $l35 + ($l19 + $l28);
continue 1;
}
B1563:
$l36 = (namespace\__loadI32($l17 + 148));
if ((!(($l36 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B1135; }
$t445 = namespace\__loadI64($l0 + 2136);
$l22 = (namespace\__loadI32($l17 + 152));
if ((!(($l22 ^ \PHP_INT_MIN) < ($t445 ^ \PHP_INT_MIN)))) { goto B1134; }
$l40 = (namespace\__loadI64($l17 + 104));
$l22 = ((namespace\__loadI32($l0 + 2128)) + ((($l22 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l19 = (namespace\__loadF64($l22 + 64));
$l73 = (namespace\__loadF64($l22 + 32));
$l35 = (namespace\__loadF64($l22 + 80));
$l6 = (namespace\__loadF64($l22 + 48));
$t454 = namespace\__loadI32($l0 + 3080);
$l27 = (namespace\__loadI64($l0 + 3088));
F410::run(($l17 + 3336) & 0xFFFFFFFF, ($l17 + 168) & 0xFFFFFFFF, $l23, (($l27 === 0)) ? 1298688 : $t454, $l27);
$l51 = 1;
$l53 = 1;
if (((((F1692::run(($l17 + 64) & 0xFFFFFFFF)) & 1) === 0))) { goto B2042; }
$l22 = ($l71 + ((($l36 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l36 = (namespace\__loadI32($l22 + 3000));
$l53 = ((($l36 > 1)) ? $l36 : 1);
$l22 = (namespace\__loadI32($l22 + 2996));
$l51 = ((($l22 > 1)) ? $l22 : 1);
B2042:
$l6 = $l6 + $l35;
$l36 = (namespace\__loadI32($l17 + 96));
$l22 = ($l36 + 24) & 0xFFFFFFFF;
$l39 = (\is_int($v64 = $l40 + -1) ? $v64 : namespace\__add64($l40, -1));
$l4 = $l28 + (0.5);
$l27 = 0;
$l79 = (namespace\__loadF64($l17 + 3344));
$l35 = $l79;
$l73 = $l73 + $l19;
$l19 = $l73;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 !== $l27))) { goto B2068; }
$l27 = $l40;
goto B1132;
B2068:
$l28 = (namespace\__loadF64((($l22 + 4294967280) & 0xFFFFFFFF)));
$l35 = $l28 - $l35;
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B2075; }
if ((($l35 != (0.0)))) { goto B2074; }
B2075:
$l35 = 0.0;
B2074:
$t466 = namespace\__loadF64($l22);
$t467 = $l19 + $l35;
$l35 = $t466;
$l19 = $t467 + $l35;
if (((((int)(((((($l39 === $l27)) ? $l6 : (0.0)) + $l19) <= $l4))) === 0))) { goto B2086; }
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$l35 = $l35 + $l28;
continue 1;
B2086:
break;
}
if ((((int)(!(($l27 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) | ($l2 ^ 1))) { goto B1132; }
namespace\__copy($__bloodpdfEngineM, $l63, ($l17 + 168) & 0xFFFFFFFF, 104);
goto B1131;
B1562:
$l22 = 0;
$l27 = (namespace\__loadI64(0 + 1298456));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f153($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1298456, $l27);
namespace\__copy($__bloodpdfEngineM, $l62, ($l17 + 64) & 0xFFFFFFFF, 104);
goto B1128;
B1553:
$l27 = (namespace\__loadI64($l17 + 1464));
if (((((int)(($l27 === 0))) === 0))) { goto B1126; }
if (($l37)) { goto B1430; }
B1432:
$l27 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l27 === 0))) { goto B1133; }
if (($l2 & ((int)((($l27 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))))) { goto B1429; }
goto B1124;
B1431:
$l27 = (namespace\__loadI64($l17 + 1464));
if ((($l27 !== 0))) { goto B1126; }
B1430:
if ((($l2 === 0))) { goto B1124; }
B1429:
if (((((int)((($l35 + ($l3 + $l7)) > $l59))) === 0))) { goto B1124; }
goto B1125;
B1145:
namespace\f48(1515031057, 562);
namespace\__trap();
B1144:
namespace\f45(1515031057, 604);
namespace\__trap();
B1143:
namespace\f45(1515031057, 656);
namespace\__trap();
B1142:
namespace\f45(1515031057, 725);
namespace\__trap();
B1141:
namespace\f45(1515031057, 938);
namespace\__trap();
B1140:
namespace\f45(1515031057, 966);
namespace\__trap();
B1139:
namespace\f45(1515031057, 1024);
namespace\__trap();
B1138:
namespace\f48(1267697906, 7);
namespace\__trap();
B1137:
namespace\f48(1267697906, 127);
namespace\__trap();
B1136:
namespace\f48(1267697906, 224);
namespace\__trap();
B1135:
namespace\f48(1267697906, 855);
namespace\__trap();
B1134:
namespace\f48(1267697906, 864);
namespace\__trap();
B1133:
namespace\f45(1515031057, 1259);
namespace\__trap();
B1132:
if ((((int)(($l27 !== 0))) | ($l2 ^ 1))) { goto B1130; }
namespace\__copy($__bloodpdfEngineM, $l63, ($l17 + 168) & 0xFFFFFFFF, 104);
B1131:
$l49 = 0;
$l22 = 1;
goto B1127;
B1130:
$l39 = (((1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))) ? $l27 : 1;
if (((($l39 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B2188; }
namespace\__copy($__bloodpdfEngineM, $l62, ($l17 + 168) & 0xFFFFFFFF, 104);
$l49 = 1;
$l22 = 0;
goto B1127;
B2188:
if ((!(($l51 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B2197; }
$l27 = (\is_int($v64 = $l40 - $l39) ? $v64 : namespace\__sub64($l40, $l39));
if ((!(($l27 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN)))) { goto B2197; }
$l27 = (\is_int($v64 = $l53 - $l27) ? $v64 : namespace\__sub64($l53, $l27));
$l53 = (\is_int($v64 = $l39 - $l27) ? $v64 : namespace\__sub64($l39, $l27));
$l53 = ((($l51 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN))) ? $l53 : $l51;
$l39 = ((($l27 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? (((($l53 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? $l53 : $l39) : $l51;
B2197:
$l27 = 0;
namespace\__storeI64($l20, 0);
namespace\__storeI64($l20 + 8, 0);
$l51 = (namespace\__loadI64($l17 + 112));
namespace\__storeI64($l20 + 16, 0);
$l22 = 0;
namespace\f78(($l17 + 24) & 0xFFFFFFFF, 0, 0, 0, 104, $l39, 0, 2535395813);
namespace\__storeI64($l17 + 2304, 0);
namespace\__storeI32($l17 + 2300, 0);
namespace\__storeI64($l17 + 2312, (namespace\__loadI64($l17 + 40)));
namespace\__storeI6432($l17 + 2296, (namespace\__loadI64($l17 + 24)));
$l53 = 0;
if ((($l40 === $l39))) { goto B2223; }
namespace\f78($l17, 0, 0, 0, 104, (\is_int($v64 = $l40 - $l39) ? $v64 : namespace\__sub64($l40, $l39)), 0, 2535395813);
$l22 = (namespace\__loadI32($l17));
$l53 = (namespace\__loadI64($l17 + 16));
B2223:
namespace\__store24($l17 + 2272, $l53, 0, $l22);
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 === $l27))) { goto B2237; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, $l22, 104);
if ((($l51 !== 0))) { goto B2243; }
F329::run(($l17 + 1512) & 0xFFFFFFFF);
B2243:
namespace\f113(((($l27 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? (($l17 + 2296) & 0xFFFFFFFF) : (($l17 + 2272) & 0xFFFFFFFF), ($l17 + 1512) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
B2237:
$l27 = (namespace\__loadI64(0 + 1298456));
$l39 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l39 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1)))) | ($l27 & -4294967296));
namespace\f153($l36, ($l36) ? ((($l51 === 0)) ? $l40 : 0) : $l40, $l51);
namespace\__storeI6432(0 + 1298456, $l27);
$l27 = (namespace\__loadI64($l17 + 2304));
$l40 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
if (((($l27 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B2261; }
$l22 = ((namespace\__loadI32($l17 + 2296)) + (namespace\__mul32((($l40 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t496 = namespace\__loadF64($l22 + 8);
$t497 = namespace\__loadF64($l22 + 24);
$l35 = ($t496 + $t497) - $l79;
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B2268; }
if ((($l35 != (0.0)))) { goto B2267; }
B2268:
$l35 = 0.0;
B2267:
$l4 = (namespace\__loadF64($l17 + 80));
namespace\__storeF64($l17 + 3248, $l4);
$l28 = (namespace\__loadF64($l17 + 72));
namespace\__storeF64($l17 + 3240, $l28);
$l80 = (namespace\__loadF64($l17 + 64));
namespace\__storeF64($l17 + 3232, $l80);
$l81 = (namespace\__loadF64($l17 + 3352));
namespace\__storeF64($l17 + 3144, $l81);
namespace\__storeF64($l17 + 3136, $l79);
$l79 = (namespace\__loadF64($l17 + 3336));
namespace\__storeF64($l17 + 3128, $l79);
namespace\__storeF64($l17 + 3152, $l35);
namespace\__storeF64($l17 + 3256, $l73 + $l35);
F1693::run(($l17 + 3544) & 0xFFFFFFFF, $l0, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 3232) & 0xFFFFFFFF, ($l17 + 3128) & 0xFFFFFFFF, 1, 0, ($l17 + 2296) & 0xFFFFFFFF);
$l27 = (namespace\__loadI64($l17 + 2280));
if ((($l27 === 0))) { goto B2260; }
$l22 = (namespace\__loadI32($l17 + 2272));
$l36 = ($l22 + (namespace\__mul32((($l27 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t508 = namespace\__loadF64((($l36 + 4294967200) & 0xFFFFFFFF));
$t509 = namespace\__loadF64((($l36 + 4294967216) & 0xFFFFFFFF));
$l35 = (namespace\__loadF64($l22 + 8));
$l19 = ($t508 + $t509) - $l35;
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B2305; }
if ((($l19 != (0.0)))) { goto B2304; }
B2305:
$l19 = 0.0;
B2304:
$l35 = $l28 - $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2322; }
F112::run($l0, $l22, 0.0, $l35);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
B2322:
namespace\__storeF64($l17 + 2336, $l4);
namespace\__storeF64($l17 + 2328, $l28);
namespace\__storeF64($l17 + 2320, $l80);
namespace\__storeF64($l17 + 2808, $l81);
namespace\__storeF64($l17 + 2800, $l28);
namespace\__storeF64($l17 + 2792, $l79);
namespace\__storeF64($l17 + 2816, $l19);
namespace\__storeF64($l17 + 2344, $l6 + $l19);
$l22 = 0;
F1693::run(($l17 + 3440) & 0xFFFFFFFF, $l0, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 2320) & 0xFFFFFFFF, ($l17 + 2792) & 0xFFFFFFFF, 0, 1, ($l17 + 2272) & 0xFFFFFFFF);
namespace\f473(0, 0, 0);
namespace\__copy($__bloodpdfEngineM, $l62, ($l17 + 3544) & 0xFFFFFFFF, 104);
namespace\__copy($__bloodpdfEngineM, $l63, ($l17 + 3440) & 0xFFFFFFFF, 104);
$l49 = 0;
goto B1127;
B2261:
namespace\f45(1267697906, 1117);
namespace\__trap();
B2260:
namespace\f48(1267697906, 1169);
namespace\__trap();
B1129:
if ((((int)(($l27 !== 0))) | ($l2 ^ 1))) { goto B2355; }
$l40 = (namespace\__loadI64($l17 + 3864));
$l39 = (namespace\__loadI64($l17 + 3856));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3848));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2366; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, $l22, 104);
namespace\f113($l20, ($l17 + 1512) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
B2366:
$l27 = (namespace\__loadI64(0 + 1298456));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f153($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1298456, $l27);
$l40 = (namespace\__loadI64($l17 + 3816));
$l39 = (namespace\__loadI64($l17 + 3808));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3800));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2392; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3440) & 0xFFFFFFFF, $l22, 104);
namespace\f113($l20, ($l17 + 3440) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
B2392:
$l27 = (namespace\__loadI64(0 + 1298456));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f153($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1298456, $l27);
$t525 = namespace\__loadF64($l17 + 72);
$l19 = $l4 + ($l79 + ($l73 + $t525));
$l35 = (((namespace\__loadF64($l17 + 88)) - $l73) - $l79) - $l4;
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B2413; }
if ((($l35 != (0.0)))) { goto B2412; }
B2413:
$l35 = 0.0;
B2412:
namespace\__storeF64($l17 + 2344, $l35);
namespace\__storeF64($l17 + 2336, (namespace\__loadF64($l17 + 80)));
namespace\__storeF64($l17 + 2328, $l19);
namespace\__storeF64($l17 + 2320, (namespace\__loadF64($l17 + 64)));
F145::run(($l17 + 3336) & 0xFFFFFFFF, 8, ($l17 + 2320) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3752) & 0xFFFFFFFF);
namespace\__storeI32($l17 + 3428, $l76);
namespace\f113($l20, ($l17 + 3336) & 0xFFFFFFFF);
$l40 = (namespace\__loadI64($l17 + 3792));
$l39 = (namespace\__loadI64($l17 + 3784));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3776));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2440; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3232) & 0xFFFFFFFF, $l22, 104);
namespace\f113($l20, ($l17 + 3232) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
B2440:
$l27 = (namespace\__loadI64(0 + 1298456));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f153($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1298456, $l27);
$l40 = (namespace\__loadI64($l17 + 3840));
$l39 = (namespace\__loadI64($l17 + 3832));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3824));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2466; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3128) & 0xFFFFFFFF, $l22, 104);
namespace\f113($l20, ($l17 + 3128) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
B2466:
$l49 = 0;
$l27 = (namespace\__loadI64(0 + 1298456));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f153($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1298456, $l27);
namespace\__copy($__bloodpdfEngineM, $l63, ($l17 + 64) & 0xFFFFFFFF, 104);
$l22 = 1;
goto B1127;
B2355:
$l39 = (((1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))) ? $l27 : 1;
if (((($l39 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B2489; }
$l40 = (namespace\__loadI64($l17 + 3864));
$l39 = (namespace\__loadI64($l17 + 3856));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3848));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2501; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, $l22, 104);
namespace\f113($l20, ($l17 + 1512) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
B2501:
$l27 = (namespace\__loadI64(0 + 1298456));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f153($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1298456, $l27);
$l40 = (namespace\__loadI64($l17 + 3816));
$l39 = (namespace\__loadI64($l17 + 3808));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3800));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2527; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3440) & 0xFFFFFFFF, $l22, 104);
namespace\f113($l20, ($l17 + 3440) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
B2527:
$l27 = (namespace\__loadI64(0 + 1298456));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f153($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1298456, $l27);
$t552 = namespace\__loadF64($l17 + 72);
$l19 = $l4 + ($l79 + ($l73 + $t552));
$l35 = (((namespace\__loadF64($l17 + 88)) - $l73) - $l79) - $l4;
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B2548; }
if ((($l35 != (0.0)))) { goto B2547; }
B2548:
$l35 = 0.0;
B2547:
namespace\__storeF64($l17 + 2344, $l35);
namespace\__storeF64($l17 + 2336, (namespace\__loadF64($l17 + 80)));
namespace\__storeF64($l17 + 2328, $l19);
namespace\__storeF64($l17 + 2320, (namespace\__loadF64($l17 + 64)));
F145::run(($l17 + 3336) & 0xFFFFFFFF, 8, ($l17 + 2320) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3752) & 0xFFFFFFFF);
namespace\__storeI32($l17 + 3428, $l76);
namespace\f113($l20, ($l17 + 3336) & 0xFFFFFFFF);
$l40 = (namespace\__loadI64($l17 + 3792));
$l39 = (namespace\__loadI64($l17 + 3784));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3776));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2575; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3232) & 0xFFFFFFFF, $l22, 104);
namespace\f113($l20, ($l17 + 3232) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
B2575:
$l27 = (namespace\__loadI64(0 + 1298456));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f153($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1298456, $l27);
$l40 = (namespace\__loadI64($l17 + 3840));
$l39 = (namespace\__loadI64($l17 + 3832));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3824));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2601; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3128) & 0xFFFFFFFF, $l22, 104);
namespace\f113($l20, ($l17 + 3128) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
B2601:
$l22 = 0;
$l27 = (namespace\__loadI64(0 + 1298456));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f153($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1298456, $l27);
namespace\__copy($__bloodpdfEngineM, $l62, ($l17 + 64) & 0xFFFFFFFF, 104);
goto B1128;
B2489:
$l27 = 0;
namespace\__zero24($l17 + 3104);
namespace\__storeI64($l17 + 3080, 0);
namespace\__storeI64($l17 + 3088, 0);
namespace\__storeI64($l17 + 3096, 0);
$l51 = (namespace\__loadI64($l17 + 3768));
$l22 = $l49;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 === $l27))) { goto B2633; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 3440) & 0xFFFFFFFF, $l22, 104);
namespace\f113(((($l27 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? (($l17 + 3104) & 0xFFFFFFFF) : (($l17 + 3080) & 0xFFFFFFFF), ($l17 + 3440) & 0xFFFFFFFF);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
continue 1;
}
B2633:
$l27 = (namespace\__loadI64(0 + 1298456));
$l39 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l39 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1)))) | ($l27 & -4294967296));
namespace\f153($l49, ($l49) ? ((($l51 === 0)) ? $l40 : 0) : $l40, $l51);
namespace\__storeI6432(0 + 1298456, $l27);
namespace\__storeI64($l17 + 3056, 0);
namespace\__storeI64($l17 + 3064, 0);
namespace\__storeI64($l17 + 3072, 0);
$l40 = (namespace\__loadI64($l17 + 3808));
$l27 = $l40;
$l36 = (namespace\__loadI32($l17 + 3800));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2660; }
F109::run(($l17 + 1512) & 0xFFFFFFFF, $l22, $l57, $l58);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
namespace\f113(($l17 + 3056) & 0xFFFFFFFF, ($l17 + 1512) & 0xFFFFFFFF);
continue 1;
}
B2660:
namespace\__zero24($l17 + 3032);
$l39 = (namespace\__loadI64($l17 + 3864));
$l51 = (namespace\__loadI64($l17 + 3856));
$l27 = $l51;
$l49 = (namespace\__loadI32($l17 + 3848));
$l22 = $l49;
$l6 = (namespace\__loadF64($l17 + 72));
$l35 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2686; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 2928) & 0xFFFFFFFF, $l22, 104);
$t579 = namespace\__loadF64($l17 + 2936);
F112::run($l0, ($l17 + 2928) & 0xFFFFFFFF, 0.0, $l35 - $t579);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$t580 = namespace\__loadF64($l17 + 2952);
$l35 = $l35 + $t580;
namespace\f113(($l17 + 3032) & 0xFFFFFFFF, ($l17 + 2928) & 0xFFFFFFFF);
continue 1;
}
B2686:
$l27 = (namespace\__loadI64(0 + 1298456));
$l53 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l53 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l53 + 1) ? $v64 : namespace\__add64($l53, 1)))) | ($l27 & -4294967296));
namespace\f153($l49, ($l49) ? ((($l39 === 0)) ? $l51 : 0) : $l51, $l39);
namespace\__storeI6432(0 + 1298456, $l27);
$l35 = ($l19 + $l79) + $l35;
$l39 = (namespace\__loadI64($l17 + 3816));
$l27 = $l40;
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2713; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 2824) & 0xFFFFFFFF, $l22, 104);
$t584 = namespace\__loadF64($l17 + 2832);
F112::run($l0, ($l17 + 2824) & 0xFFFFFFFF, 0.0, $l35 - $t584);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$t585 = namespace\__loadF64($l17 + 2848);
$l35 = $l35 + ($l19 + $t585);
namespace\f113(($l17 + 3032) & 0xFFFFFFFF, ($l17 + 2824) & 0xFFFFFFFF);
continue 1;
}
B2713:
$l27 = (namespace\__loadI64(0 + 1298456));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f153($l36, ($l36) ? ((($l39 === 0)) ? $l40 : 0) : $l40, $l39);
namespace\__storeI6432(0 + 1298456, $l27);
$l22 = (namespace\__loadI32($l17 + 3104));
$l27 = (namespace\__loadI64($l17 + 3112));
$l28 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2740; }
$t590 = namespace\__loadF64((($l22 + 8) & 0xFFFFFFFF));
F112::run($l0, $l22, 0.0, $l28 - $t590);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$t591 = namespace\__loadF64((($l22 + 24) & 0xFFFFFFFF));
$l28 = $l28 + ($l19 + $t591);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
B2740:
$l4 = ($l28 - $l35) - $l19;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B2755; }
if ((($l4 != (0.0)))) { goto B2754; }
B2755:
$l4 = 0.0;
B2754:
namespace\__storeF64($l17 + 2264, $l4);
$l4 = (namespace\__loadF64($l17 + 80));
namespace\__storeF64($l17 + 2256, $l4);
namespace\__storeF64($l17 + 2248, $l35);
$l73 = (namespace\__loadF64($l17 + 64));
namespace\__storeF64($l17 + 2240, $l73);
F145::run(($l17 + 3336) & 0xFFFFFFFF, 8, ($l17 + 2240) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3104) & 0xFFFFFFFF);
namespace\__storeI32($l17 + 3428, $l76);
namespace\f113(($l17 + 3032) & 0xFFFFFFFF, ($l17 + 3336) & 0xFFFFFFFF);
namespace\__storeF64($l17 + 2808, $l4);
namespace\__storeF64($l17 + 2792, $l73);
namespace\__storeF64($l17 + 2800, $l6);
namespace\__storeF64($l17 + 2816, $l28 - $l6);
F1693::run(($l17 + 3232) & 0xFFFFFFFF, $l0, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 2792) & 0xFFFFFFFF, ($l17 + 2792) & 0xFFFFFFFF, 1, 0, ($l17 + 3032) & 0xFFFFFFFF);
namespace\__zero24($l17 + 2768);
$l40 = (namespace\__loadI64($l17 + 3064));
$l49 = ((int)(($l40 !== 0))) | $l74;
$l28 = $l19 + ((($l49) ? $l79 : (0.0)) + $l6);
$l39 = (namespace\__loadI64($l17 + 3072));
$l27 = $l40;
$l36 = (namespace\__loadI32($l17 + 3056));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2793; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 2664) & 0xFFFFFFFF, $l22, 104);
$t600 = namespace\__loadF64($l17 + 2672);
F112::run($l0, ($l17 + 2664) & 0xFFFFFFFF, 0.0, $l28 - $t600);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$t601 = namespace\__loadF64($l17 + 2688);
$l28 = $l28 + ($l19 + $t601);
namespace\f113(($l17 + 2768) & 0xFFFFFFFF, ($l17 + 2664) & 0xFFFFFFFF);
continue 1;
}
B2793:
$l27 = (namespace\__loadI64(0 + 1298456));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f153($l36, ($l36) ? ((($l39 === 0)) ? $l40 : 0) : $l40, $l39);
namespace\__storeI6432(0 + 1298456, $l27);
$l22 = (namespace\__loadI32($l17 + 3080));
$l27 = (namespace\__loadI64($l17 + 3088));
$l35 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2820; }
$t606 = namespace\__loadF64((($l22 + 8) & 0xFFFFFFFF));
F112::run($l0, $l22, 0.0, $l35 - $t606);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$t607 = namespace\__loadF64((($l22 + 24) & 0xFFFFFFFF));
$l35 = $l35 + ($l19 + $t607);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
B2820:
$l79 = ($l35 - $l28) - $l19;
if (((((int)(($l79 >= (0.0)))) === 0))) { goto B2835; }
if ((($l79 != (0.0)))) { goto B2834; }
B2835:
$l79 = 0.0;
B2834:
namespace\__storeF64($l17 + 2232, $l79);
namespace\__storeF64($l17 + 2224, $l4);
namespace\__storeF64($l17 + 2216, $l28);
namespace\__storeF64($l17 + 2208, $l73);
F145::run(($l17 + 3128) & 0xFFFFFFFF, 8, ($l17 + 2208) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3080) & 0xFFFFFFFF);
if ((($l76 === 4294967295))) { goto B2849; }
$l27 = (namespace\__loadI64($l0 + 3088));
if ((!(($l76 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B2849; }
$t613 = namespace\__loadI32($l58);
namespace\__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, ($t613 + ((($l76 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF, 696);
F595::run(($l17 + 1512) & 0xFFFFFFFF);
$t614 = namespace\f74($l58, 696, 2535395813);
namespace\__copy($__bloodpdfEngineM, $t614, ($l17 + 1512) & 0xFFFFFFFF, 696);
namespace\__storeI6432($l17 + 3220, $l27);
B2849:
namespace\f113(($l17 + 2768) & 0xFFFFFFFF, ($l17 + 3128) & 0xFFFFFFFF);
$l40 = (namespace\__loadI64($l17 + 3792));
$l39 = (namespace\__loadI64($l17 + 3784));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3776));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2872; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 2560) & 0xFFFFFFFF, $l22, 104);
$t619 = namespace\__loadF64($l17 + 2568);
F112::run($l0, ($l17 + 2560) & 0xFFFFFFFF, 0.0, $l35 - $t619);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$t620 = namespace\__loadF64($l17 + 2584);
$l35 = $l35 + ($l19 + $t620);
namespace\f113(($l17 + 2768) & 0xFFFFFFFF, ($l17 + 2560) & 0xFFFFFFFF);
continue 1;
}
B2872:
$l27 = (namespace\__loadI64(0 + 1298456));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f153($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1298456, $l27);
$l40 = (namespace\__loadI64($l17 + 3840));
$l39 = (namespace\__loadI64($l17 + 3832));
$l27 = $l39;
$l36 = (namespace\__loadI32($l17 + 3824));
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B2902; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 2456) & 0xFFFFFFFF, $l22, 104);
$t626 = namespace\__loadF64($l17 + 2464);
F112::run($l0, ($l17 + 2456) & 0xFFFFFFFF, 0.0, $l35 - $t626);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$t627 = namespace\__loadF64($l17 + 2480);
$l35 = $l35 + $t627;
namespace\f113(($l17 + 2768) & 0xFFFFFFFF, ($l17 + 2456) & 0xFFFFFFFF);
continue 1;
}
B2902:
$l22 = 0;
$l27 = (namespace\__loadI64(0 + 1298456));
$l51 = $l27 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l27 & -4294967296));
namespace\f153($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
namespace\__storeI6432(0 + 1298456, $l27);
namespace\__storeF64($l17 + 2440, $l4);
namespace\__storeF64($l17 + 2424, $l73);
namespace\__storeF64($l17 + 2432, $l6);
namespace\__storeF64($l17 + 2448, ($l81 + $l80) + ($l35 - $l6));
F1693::run(($l17 + 2320) & 0xFFFFFFFF, $l0, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 2424) & 0xFFFFFFFF, ($l17 + 2424) & 0xFFFFFFFF, $l49, 1, ($l17 + 2768) & 0xFFFFFFFF);
namespace\f473(0, 0, 0);
namespace\__copy($__bloodpdfEngineM, $l62, ($l17 + 3232) & 0xFFFFFFFF, 104);
namespace\__copy($__bloodpdfEngineM, $l63, ($l17 + 2320) & 0xFFFFFFFF, 104);
$l49 = 0;
goto B1127;
B1128:
$l49 = 1;
B1127:
namespace\__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, ($l17 + 601) & 0xFFFFFFFF, 111);
namespace\__fill($__bloodpdfEngineM, ($l17 + 601) & 0xFFFFFFFF, 0, 111);
namespace\__copy($__bloodpdfEngineM, ($l17 + 379) & 0xFFFFFFFF, ($l17 + 490) & 0xFFFFFFFF, 111);
namespace\__fill($__bloodpdfEngineM, ($l17 + 490) & 0xFFFFFFFF, 0, 111);
if (($l22)) { goto B2944; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 272) & 0xFFFFFFFF, $l65, 104);
$t630 = namespace\__loadF64($l17 + 736);
$l35 = namespace\__u64tof($l32);
$l22 = $l42 & 255;
$t631 = namespace\__loadF64($l17 + 272);
$l29 = $l29 + $l7;
$t632 = namespace\__loadF64($l17 + 280);
F112::run($l0, ($l17 + 272) & 0xFFFFFFFF, ($t630 + ($l8 + ($l38 * (($l22) ? ($l5 - $l35) : $l35)))) - $t631, $l29 - $t632);
$l19 = (namespace\__loadF64($l17 + 1440));
$t634 = namespace\__loadF64($l17 + 296);
$l29 = $l29 + $t634;
$l35 = $l29 - $l9;
if ((($l19 > $l35))) { goto B2955; }
if ((($l35 != $l35))) { goto B2955; }
if ((($l19 == $l35))) { goto B2965; }
$l19 = $l35;
goto B2955;
B2965:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B2955:
namespace\__storeF64($l17 + 1440, $l19);
$l27 = (namespace\__loadI64($l17 + 1432));
namespace\__storeI64($l17 + 1432, ((($l27 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN))) ? $l32 : $l27);
namespace\f113($l15, ($l17 + 272) & 0xFFFFFFFF);
if (($l49)) { goto B2978; }
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if (((((int)(($l32 === 0))) === 0))) { goto B2981; }
namespace\f45(1515031057, 1124);
namespace\__trap();
B2981:
namespace\__storeF64($l17 + 1448, $l9);
$l36 = 0;
F1690::run($l0, ($l17 + 1296) & 0xFFFFFFFF, $l32, $l10, $l11, $l12, $l8, $l9, $l30, (int)(($l22 !== 0)), $l37, ($l17 + 1448) & 0xFFFFFFFF, ($l17 + 1440) & 0xFFFFFFFF, ($l17 + 1432) & 0xFFFFFFFF, $l15);
namespace\__copy($__bloodpdfEngineM, $l65, $l64, 104);
$l22 = 1;
namespace\__storeI328($l17 + 1320, 1);
namespace\__copy($__bloodpdfEngineM, $l66, ($l17 + 1512) & 0xFFFFFFFF, 111);
goto B2943;
B2978:
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if (((((int)(($l21 === 0))) === 0))) { goto B2942; }
namespace\f45(1515031057, 1178);
namespace\__trap();
B2944:
$l22 = 0;
$l36 = 1;
if (($l49)) { continue 1; }
$l29 = (namespace\__loadF64($l17 + 1440));
if ((($l29 > $l3))) { goto B3007; }
if ((($l3 != $l3))) { goto B3007; }
if ((($l29 == $l3))) { goto B3014; }
$l29 = $l3;
goto B3007;
B3014:
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1];
B3007:
namespace\__storeF64($l17 + 1440, $l29);
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if (((((int)(($l32 === 0))) === 0))) { goto B3023; }
namespace\f45(1515031057, 1195);
namespace\__trap();
B3023:
namespace\__storeF64($l17 + 1448, $l9);
$l36 = 0;
F1690::run($l0, ($l17 + 1296) & 0xFFFFFFFF, $l32, $l10, $l11, $l12, $l8, $l9, $l30, (int)((($l42 & 255) !== 0)), $l37, ($l17 + 1448) & 0xFFFFFFFF, ($l17 + 1440) & 0xFFFFFFFF, ($l17 + 1432) & 0xFFFFFFFF, $l15);
namespace\__copy($__bloodpdfEngineM, $l65, $l64, 104);
$l22 = 1;
namespace\__storeI328($l17 + 1320, 1);
namespace\__copy($__bloodpdfEngineM, $l66, ($l17 + 1512) & 0xFFFFFFFF, 111);
B2943:
$l21 = 0;
$l69 = 0;
$l31 = 0.0;
$l2 = 0;
$l29 = $l9;
continue 1;
B2942:
$l36 = 1;
$l22 = 0;
$l31 = (namespace\__loadF64($l17 + 728));
goto B1120;
B1126:
if ((!(($l32 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1124; }
$t651 = namespace\__loadI64((((namespace\__loadI32($l17 + 1456)) + (((($l32 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
if (((($l21 ^ \PHP_INT_MIN) < ($t651 ^ \PHP_INT_MIN)))) { goto B1124; }
B1125:
$l19 = (namespace\__loadF64($l17 + 1448));
if ((($l29 > $l19))) { goto B3058; }
if ((($l19 != $l19))) { goto B3058; }
if ((($l29 == $l19))) { goto B3065; }
$l29 = $l19;
goto B3058;
B3065:
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1];
B3058:
$l19 = (namespace\__loadF64($l17 + 1440));
$l29 = $l29 - $l9;
if ((($l19 > $l29))) { goto B3073; }
if ((($l29 != $l29))) { goto B3073; }
if ((($l19 == $l29))) { goto B3081; }
$l19 = $l29;
goto B3073;
B3081:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B3073:
namespace\__storeF64($l17 + 1440, $l19);
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l32 === 0))) { goto B1123; }
namespace\__storeF64($l17 + 1448, $l9);
F1690::run($l0, ($l17 + 1296) & 0xFFFFFFFF, $l32, $l10, $l11, $l12, $l8, $l9, $l30, (int)((($l42 & 255) !== 0)), $l37, ($l17 + 1448) & 0xFFFFFFFF, ($l17 + 1440) & 0xFFFFFFFF, ($l17 + 1432) & 0xFFFFFFFF, $l15);
$l21 = 0;
$l7 = 0.0;
$l29 = $l9;
B1124:
$l19 = namespace\__u64tof($l32);
$l31 = ($l42 & 255) ? ($l5 - $l19) : $l19;
$l29 = $l7 + $l29;
if ((((namespace\__loadI328U($l17 + 1294)) !== 3))) { goto B1122; }
if ((($l32 === 0))) { goto B3105; }
$l19 = 0.0;
if (((((int)(((namespace\__loadF64($l17 + 1448)) > ($l29 + (0.1))))) === 0))) { goto B1121; }
B3105:
$l19 = (namespace\__loadF64($l17 + 1192)) - $l8;
goto B1121;
B1123:
namespace\f45(1515031057, 1290);
namespace\__trap();
B1122:
$l19 = (namespace\__loadF64($l17 + 736));
B1121:
$t669 = namespace\__loadF64($l17 + 1192);
$t670 = namespace\__loadF64($l17 + 1200);
F112::run($l0, ($l17 + 1192) & 0xFFFFFFFF, (($l8 + ($l38 * $l31)) + $l19) - $t669, $l29 - $t670);
$l19 = (namespace\__loadF64($l17 + 1440));
$l29 = $l35 + $l29;
$l35 = $l29 - $l9;
if ((($l19 > $l35))) { goto B3126; }
if ((($l35 != $l35))) { goto B3126; }
if ((($l19 == $l35))) { goto B3135; }
$l19 = $l35;
goto B3126;
B3135:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B3126:
namespace\__storeF64($l17 + 1440, $l19);
$l27 = (namespace\__loadI64($l17 + 1432));
namespace\__storeI64($l17 + 1432, ((($l27 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN))) ? $l32 : $l27);
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if (((((int)(($l21 === 0))) === 0))) { goto B3147; }
namespace\f45(1515031057, 1425);
namespace\__trap();
B3147:
$l31 = (namespace\__loadF64($l17 + 728));
namespace\f113($l15, ($l17 + 1192) & 0xFFFFFFFF);
$l36 = 1;
$l22 = 0;
B1120:
$l69 = $l70;
$l2 = 1;
continue 1;
}
B773:
namespace\f45(1515031057, 422);
namespace\__trap();
B772:
namespace\f45(1515031057, 390);
namespace\__trap();
B108:
$l29 = $l19;
B107:
$l38 = (namespace\__loadF64($l17 + 1480));
if ((($l32 !== 0))) { goto B3176; }
if (((((int)(($l38 >= (0.0)))) === 0))) { goto B3179; }
if ((($l38 != (0.0)))) { goto B3175; }
B3179:
$l38 = 0.0;
goto B3175;
B3176:
$l38 = (F413::run($l28, $l38));
B3175:
$l31 = $l35 + ($l31 + $l38);
$l28 = (namespace\__loadF64($l17 + 1496));
continue 1;
B106:
$l29 = $l19;
B105:
$l40 = (namespace\__loadI64((($l34 + 40) & 0xFFFFFFFF)));
$l32 = 0;
$l36 = ($l34 + 32) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l34 = ((namespace\__mul32((($l32 & 0xFFFFFFFF)), 104)) + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 === $l32))) { continue 3; }
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
$l33 = ((namespace\__loadI32($l36)) + $l34) & 0xFFFFFFFF;
$l37 = ($l34 + 104) & 0xFFFFFFFF;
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
B72:
$__bloodpdfEngineG0 = ($l17 + 3872) & 0xFFFFFFFF;
return $l19;
}
}
