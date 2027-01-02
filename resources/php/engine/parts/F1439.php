<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1439 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0.0;
$l44 = 0;
$l45 = 0.0;
$l17 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
$l18 = ($l0 + 3024) & 0xFFFFFFFF;
$l19 = ($l0 + 472) & 0xFFFFFFFF;
$l20 = ($l0 + 4152) & 0xFFFFFFFF;
$l21 = ($l0 + 4352) & 0xFFFFFFFF;
$l22 = ($l0 + 2776) & 0xFFFFFFFF;
$l23 = \unpack('q', \pack('e', $l12))[1];
$l24 = ($l17 + 112) & 0xFFFFFFFF;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === $l7))) { goto B42; }
$l26 = ($l6 + (namespace\__mul32((($l25 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$l27 = (namespace\__loadI328U($l26 + 16));
$l28 = (namespace\__loadI64($l26 + 8));
$l29 = (namespace\__loadI64($l26));
$l30 = $l12;
$l31 = (namespace\__loadF64($l26 + 48));
if ((($l12 > $l31))) { goto B53; }
$l30 = $l12;
if ((($l31 != $l31))) { goto B53; }
if ((($l12 == $l31))) { goto B61; }
$l30 = $l31;
goto B53;
B61:
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l31))[1]) & $l23)))[1];
B53:
$l32 = (namespace\__loadF64($l26 + 24));
$l31 = (namespace\__loadF64($l26 + 32));
F1443::run(($l17 + 64) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l29, $l28, 0.0, $l10, $l11, $l30, $l13);
$l33 = (namespace\__loadI64($l17 + 104));
$l34 = (namespace\__loadI64($l17 + 96));
$l35 = (namespace\__loadF64($l17 + 88));
$l36 = (namespace\__loadF64($l17 + 80));
$l30 = (namespace\__loadF64($l17 + 72));
$l37 = (namespace\__loadF64($l17 + 64));
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : namespace\__add64($l25, 1));
$l26 = $l27 | ((int)(($l25 === $l7)));
$l27 = (F1165::run($l14, $l15, $l26, $l16));
if (((($l28 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B41; }
if (((($l5 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B41; }
$l38 = $l32 - $l8;
$l39 = $l27 & 255;
$l27 = (int)(($l39 === 3));
$l40 = ($l26 & 1) ? ($l27 & ((int)((($l15 & 255) === 6)))) : $l27;
$l41 = (\is_int($v64 = $l28 - $l29) ? $v64 : namespace\__sub64($l28, $l29));
$l28 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l42 = ((($l29 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l26 = ($l4 + $l42) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l28 = (\is_int($v64 = $l28 + -1) ? $v64 : namespace\__add64($l28, -1));
if ((($l28 === 0))) { goto B102; }
$l29 = (namespace\__loadI64($l26));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B40; }
$l26 = ($l26 + 8) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l2 + (namespace\__mul32((($l29 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF))) !== 8))) { continue 1; }
break;
}
namespace\__storeI64($l17 + 200, (namespace\__loadI64($l0 + 2928)));
namespace\__storeI64($l17 + 192, (namespace\__loadI64($l0 + 2904)));
namespace\__storeI64($l17 + 184, (namespace\__loadI64($l0 + 2880)));
namespace\__storeI64($l17 + 176, (namespace\__loadI64($l0 + 2856)));
namespace\__storeI64($l17 + 168, (namespace\__loadI64($l0 + 3008)));
namespace\__storeI64($l17 + 160, (namespace\__loadI64($l0 + 3000)));
namespace\__storeI64($l17 + 152, (namespace\__loadI64($l0 + 2992)));
$l43 = $l35;
$l32 = $l30 + $l36;
if ((($l35 > $l32))) { goto B133; }
$l43 = $l35;
if ((($l32 != $l32))) { goto B133; }
$l43 = $l32;
if ((($l35 != $l32))) { goto B133; }
$l43 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l32))[1]) & (\unpack('q', \pack('e', $l35))[1]))))[1];
B133:
$l36 = (namespace\__loadF64($l0 + 4200));
$l44 = (namespace\__loadI64($l0 + 4360));
namespace\__storeF64($l17 + 104, $l9);
namespace\__storeF64($l17 + 96, $l31);
namespace\__storeF64($l17 + 88, $l38);
namespace\__storeF64($l17 + 72, $l43);
namespace\__storeF64($l17 + 64, $l36);
namespace\__storeF64($l17 + 80, $l30 + $l36);
namespace\__fill($__bloodpdfEngineM, $l24, 0, 35);
$l28 = (\is_int($v64 = $l34 + $l33) ? $v64 : namespace\__add64($l34, $l33));
if (((($l28 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B39; }
$l43 = 0.0;
if (((($l40 & ((int)(($l28 !== 0)))) !== 1))) { goto B161; }
$l30 = $l31 - $l37;
if (((((int)(($l30 >= (0.0)))) === 0))) { goto B165; }
if ((($l30 != (0.0)))) { goto B164; }
B165:
$l30 = 0.0;
B164:
$l36 = $l31;
$l43 = namespace\__fdiv($l30, (namespace\__u64tof($l28)));
if ((($l43 > (0.0)))) { goto B160; }
B161:
if (((($l16 & 1) === 0))) { goto B179; }
if ((($l37 > $l31))) { goto B38; }
B179:
$l36 = $l37;
B160:
if ((($l27 === 0))) { goto B189; }
if (((($l16 & 1) === 0))) { goto B188; }
goto B37;
B189:
$l26 = (1 << ($l39 & 31)) & 0xFFFFFFFF;
if (((($l26 & 25) === 0))) { goto B187; }
B188:
$l45 = $l38;
goto B36;
B187:
if (($l26 & 36)) { goto B37; }
$l45 = (($l31 > $l36)) ? ($l38 + (($l31 - $l36) * (0.5))) : $l38;
goto B36;
B102:
$l32 = $l30 + $l36;
goto B35;
B42:
$__bloodpdfEngineG0 = ($l17 + 208) & 0xFFFFFFFF;
return;
B41:
namespace\f48(1903537232, 57);
namespace\__trap();
B40:
namespace\f48(674127299, 6);
namespace\__trap();
B39:
namespace\f45(674127299, 56);
namespace\__trap();
B38:
$l45 = ($l38 + $l31) - $l37;
$l36 = $l37;
goto B36;
B37:
$l45 = (($l31 > $l36)) ? ($l38 + ($l31 - $l36)) : $l38;
B36:
$l28 = 0;
namespace\__zero24($l17 + 40);
$l42 = ($l4 + $l42) & 0xFFFFFFFF;
$l30 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l39 = 1;
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l26 = ($l42 + (((($l28 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === $l28))) { goto B251; }
$l29 = (namespace\__loadI64($l26));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B250; }
$l34 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
$l31 = 0.0;
$l27 = ($l2 + (namespace\__mul32((($l29 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$l40 = (namespace\__loadI328U($l27));
$t51 = $l40;
if ($t51 === 0) { goto B267; } elseif ($t51 === 1) { goto B262; } elseif ($t51 === 2) { goto B264; } elseif ($t51 === 3) { goto B264; } elseif ($t51 === 4) { goto B264; } elseif ($t51 === 5) { goto B245; } elseif ($t51 === 6) { goto B266; } elseif ($t51 === 7) { goto B265; } elseif ($t51 === 8) { goto B268; } else { goto B264; }
B268:
$l31 = $l30;
if (((($l16 & 1) === 0))) { goto B276; }
$t53 = namespace\__loadF64($l27 + 192);
$l31 = ($l36 - $l30) - $t53;
B276:
$t54 = F106::run($l0, $l27, $l45 + $l31, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 40) & 0xFFFFFFFF);
$l31 = (namespace\__loadF64($l27 + 192));
goto B261;
B267:
if (($l39 & 1)) { goto B248; }
if (((($l33 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B249; }
namespace\f48(674127299, 184);
namespace\__trap();
B266:
$l27 = (F1435::run((namespace\__loadI32($l27 + 8))));
if ((((namespace\__loadI328U($l27 + 237)) === 0))) { goto B263; }
$t62 = namespace\__loadF64($l27 + 120);
$t63 = namespace\__loadF64($l27 + 112);
$l31 = $t62 + $t63;
goto B245;
B265:
if ((((namespace\__loadI328U($l27 + 49)) === 0))) { goto B246; }
$t66 = namespace\__loadF64($l27 + 40);
$t67 = namespace\__loadF64($l27 + 32);
$l31 = $t66 + $t67;
goto B245;
B264:
$l31 = 0.0;
if ((((namespace\__loadI328U($l27 + 344)) === 0))) { goto B314; }
$t70 = namespace\__loadF64($l27 + 264);
$t71 = namespace\__loadF64($l27 + 272);
$l31 = $t70 + $t71;
B314:
$t72 = namespace\__loadF64($l27 + 192);
$l30 = $l30 + ($l31 + $t72);
$t73 = $l40;
if ($t73 === 0) { goto B247; } elseif ($t73 === 1) { goto B260; } elseif ($t73 === 2) { goto B260; } elseif ($t73 === 3) { goto B260; } elseif ($t73 === 4) { goto B260; } elseif ($t73 === 5) { goto B244; } elseif ($t73 === 6) { goto B244; } elseif ($t73 === 7) { goto B244; } else { goto B260; }
B263:
$t74 = namespace\__loadF64($l27 + 104);
$t75 = namespace\__loadF64($l27 + 96);
$l31 = $t74 + $t75;
goto B245;
B262:
$t76 = namespace\__loadF64($l27 + 192);
$l31 = $l43 + $t76;
B261:
$l30 = $l30 + $l31;
B260:
$l28 = $l34;
continue 3;
B251:
$t77 = namespace\__loadI32($l0 + 4352);
$l29 = (namespace\__loadI64($l0 + 4360));
$l27 = (($l29 === 0)) ? 1299584 : $t77;
$l41 = (namespace\__loadI64($l17 + 56));
$l34 = (namespace\__loadI64($l17 + 48));
$l28 = $l34;
$l40 = (namespace\__loadI32($l17 + 40));
$l26 = $l40;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 === 0))) { goto B352; }
F1779::run($l17, $l20, $l26, $l19, $l18, $l22, $l27, $l29, $l1);
namespace\__copy($__bloodpdfEngineM, $l20, $l17, 40);
$l28 = (\is_int($v64 = $l28 + -1) ? $v64 : namespace\__add64($l28, -1));
$l26 = ($l26 + 112) & 0xFFFFFFFF;
continue 1;
}
B352:
namespace\f150($l40, $l34, $l41);
F494::run($l21, $l44);
F493::run($l22, ($l17 + 152) & 0xFFFFFFFF);
goto B35;
B250:
namespace\f48(674127299, 120);
namespace\__trap();
B249:
if (((((F154::run(($l2 + (namespace\__mul32((($l33 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF)) & 1) === 0))) { goto B372; }
$l30 = $l43 + $l30;
goto B248;
B372:
$l30 = ((F158::run($l27)) & 1) ? ($l43 + $l30) : $l30;
B248:
$l31 = 0.0;
if ((((namespace\__loadI328U($l27 + 344)) !== 1))) { goto B383; }
$t88 = namespace\__loadF64($l27 + 264);
$t89 = namespace\__loadF64($l27 + 272);
$l31 = $t88 + $t89;
B383:
$t90 = namespace\__loadF64($l27 + 192);
$l30 = $l30 + ($l31 + $t90);
B247:
$l39 = 0;
$l28 = $l34;
$l33 = $l29;
continue 2;
B246:
$t91 = namespace\__loadF64($l27 + 24);
$t92 = namespace\__loadF64($l27 + 16);
$l31 = $t91 + $t92;
B245:
$l30 = $l30 + $l31;
B244:
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
$l26 = ($l26 + 8) & 0xFFFFFFFF;
continue 1;
}
break;
}
break;
}
B35:
$l30 = (namespace\__loadF64($l0 + 4192));
$l31 = (($l16 & 1) ? (0.0) : $l38) + $l37;
if ((($l30 > $l31))) { goto B414; }
if ((($l31 != $l31))) { goto B414; }
if ((($l30 == $l31))) { goto B422; }
$l30 = $l31;
goto B414;
B422:
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l31))[1]) & (\unpack('q', \pack('e', $l30))[1]))))[1];
B414:
namespace\__storeF64($l0 + 4192, $l30);
if ((($l35 > $l32))) { goto B431; }
if ((($l32 != $l32))) { goto B431; }
if ((($l35 == $l32))) { goto B436; }
$l35 = $l32;
goto B431;
B436:
$l35 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l32))[1]) & (\unpack('q', \pack('e', $l35))[1]))))[1];
B431:
$t100 = namespace\__loadF64($l0 + 4200);
namespace\__storeF64($l0 + 4200, $l35 + $t100);
continue 1;
}
}
}
