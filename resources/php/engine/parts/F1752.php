<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1752 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l2 = ($__bloodpdfEngineG0 - 1024) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if ((((namespace\__loadI32($l1 + 264)) <= 64))) { goto B30; }
namespace\__storeI328($l0, 0);
goto B29;
B30:
F1746::run($l1);
$l3 = (namespace\__loadI64($l1 + 168));
$l4 = (namespace\__loadI64($l1 + 128));
$t4 = namespace\__loadI64($l1 + 120);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t4;
if (((($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B38; }
namespace\__storeI328($l0, 0);
goto B29;
B38:
$l7 = ($l1 + 112) & 0xFFFFFFFF;
$t6 = namespace\__loadI32($l7);
$l8 = ($l5) ? $l7 : $t6;
$l5 = ($l8 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI328U($l5));
if ((($l9 !== 40))) { goto B59; }
namespace\__storeI64($l1 + 168, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)));
$l5 = ((namespace\__loadI32($l1 + 264)) + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B58; }
namespace\__storeI32($l1 + 264, $l5);
F1002::run(($l2 + 888) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI32($l1 + 264));
$l8 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ((($l8 > $l5))) { goto B57; }
namespace\__storeI32($l1 + 264, $l8);
if ((((namespace\__loadI328U($l2 + 888)) !== 1))) { goto B81; }
$l5 = ($l0 + 8) & 0xFFFFFFFF;
F1746::run($l1);
$l8 = ($l2 + 896) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l1 + 168));
$l4 = (namespace\__loadI64($l1 + 128));
$t17 = namespace\__loadI64($l1 + 120);
$l9 = (int)(($l4 < -6917529027641081856));
if ((!namespace\__ltu64($l3, (($l9) ? (((($l4 >> 56) & 255)) & 31) : $t17)))) { goto B88; }
$t19 = namespace\__loadI32($l7);
if ((((namespace\__loadI328U((((($l9) ? $l7 : $t19) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 41))) { goto B88; }
namespace\__storeI64($l1 + 168, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)));
B88:
namespace\__storeI328($l0, 1);
namespace\__storeI64($l5, (namespace\__loadI64($l8)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l8 + 16)));
goto B29;
B81:
namespace\__storeI328($l0, 0);
goto B29;
B59:
$t25 = ($l9 + 4294967253) & 0xFFFFFFFF;
if ($t25 === 0) { goto B51; } elseif ($t25 === 1) { goto B115; } elseif ($t25 === 2) { goto B51; } else { goto B115; }
B115:
if ((((((($l9 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26))) { goto B52; }
$l9 = 0;
$l4 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B123; }
$l5 = (namespace\__loadI328U((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((((($l5 + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B129; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((($l4 !== 0))) { goto B128; }
namespace\f45(1971883119, 1274);
namespace\__trap();
B129:
if (((((int)((($l5 & 255) !== 46))) | $l9) & 1)) { goto B123; }
$l9 = 1;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((($l4 === 0))) { goto B56; }
B128:
namespace\__storeI64($l1 + 168, $l4);
continue 1;
}
B123:
if ((($l4 !== $l3))) { goto B151; }
namespace\__storeI328($l0, 0);
goto B29;
B151:
namespace\f67(($l2 + 312) & 0xFFFFFFFF, $l7, $l3, $l4);
$l4 = (namespace\__loadI64($l2 + 328));
namespace\__storeI64($l2 + 472, $l4);
namespace\__storeI64($l2 + 464, (namespace\__loadI64($l2 + 320)));
namespace\__storeI64($l2 + 456, (namespace\__loadI64($l2 + 312)));
F889::run(($l2 + 296) & 0xFFFFFFFF, ($l2 + 456) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l2 + 304));
$l3 = (namespace\__loadI64($l2 + 296));
if ((($l4 < 1))) { goto B170; }
namespace\f64(($l2 + 456) & 0xFFFFFFFF);
B170:
if ((($l3 !== 1))) { goto B175; }
$l10 = \unpack('e', \pack('q', $l6))[1];
$l6 = (namespace\__loadI64($l1 + 168));
$l4 = (namespace\__loadI64($l1 + 128));
$t43 = namespace\__loadI64($l1 + 120);
$l8 = (int)(($l4 < -6917529027641081856));
$l3 = ($l8) ? (((($l4 >> 56) & 255)) & 31) : $t43;
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B179; }
$t45 = namespace\__loadI32($l7);
if ((((namespace\__loadI328U((((($l8) ? $l7 : $t45) + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 37))) { goto B54; }
B179:
$l5 = ($l6 & 0xFFFFFFFF);
$l4 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B53; }
$t49 = namespace\__loadI32($l7);
if ((((((((namespace\__loadI328U((((($l8) ? $l7 : $t49) + $l5) & 0xFFFFFFFF))) & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25))) { goto B53; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((($l4 === 0))) { goto B55; }
namespace\__storeI64($l1 + 168, $l4);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
B175:
namespace\__storeI328($l0, 0);
goto B29;
B58:
namespace\f45(1971883119, 43);
namespace\__trap();
B57:
namespace\f45(1971883119, 54);
namespace\__trap();
B56:
namespace\f45(1971883119, 1292);
namespace\__trap();
B55:
namespace\f45(1971883119, 1382);
namespace\__trap();
B54:
$l4 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
namespace\__storeI64($l1 + 168, $l4);
if ((((namespace\__loadI328U($l1 + 136)) !== 1))) { goto B53; }
namespace\__storeI328($l0 + 24, 0);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0, 1);
namespace\__storeF64($l0 + 8, namespace\__fdiv(((namespace\__loadF64($l1 + 144)) * $l10), (100.0)));
goto B29;
B53:
namespace\f67(($l2 + 272) & 0xFFFFFFFF, $l7, $l6, $l4);
$l6 = (namespace\__loadI64($l2 + 288));
namespace\__storeI64($l2 + 352, $l6);
namespace\__storeI64($l2 + 344, (namespace\__loadI64($l2 + 280)));
namespace\__storeI64($l2 + 336, (namespace\__loadI64($l2 + 272)));
F670::run(($l2 + 248) & 0xFFFFFFFF, ($l2 + 336) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 264));
$l3 = (namespace\__loadI64($l2 + 256));
$l7 = (namespace\__loadI32($l2 + 252));
$l5 = (namespace\__loadI32($l2 + 248));
if ((($l6 < 1))) { goto B256; }
namespace\f64(($l2 + 336) & 0xFFFFFFFF);
B256:
namespace\__storeI32($l2 + 436, $l7);
namespace\__storeI32($l2 + 432, $l5);
namespace\__storeI64($l2 + 448, $l4);
namespace\__storeI64($l2 + 440, $l3);
$l7 = (int)(($l4 < -6917529027641081856));
if ((((($l7) ? (((($l4 >> 56) & 255)) & 31) : $l3) !== 1))) { goto B265; }
if ((((namespace\__loadI328U((($l7) ? (($l2 + 432) & 0xFFFFFFFF) : $l5))) !== 37))) { goto B265; }
if ((((namespace\__loadI328U($l1 + 136)) !== 1))) { goto B265; }
$l11 = (namespace\__loadF64($l1 + 144));
if ((($l4 < 1))) { goto B277; }
namespace\f64(($l2 + 432) & 0xFFFFFFFF);
B277:
namespace\__storeI328($l0 + 24, 0);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0, 1);
namespace\__storeF64($l0 + 8, namespace\__fdiv(($l11 * $l10), (100.0)));
goto B29;
B265:
$t71 = namespace\__loadF64($l1 + 176);
$t72 = namespace\__loadF64($l1 + 184);
$t73 = namespace\__loadF64($l1 + 192);
$t74 = namespace\__loadF64($l1 + 200);
$t75 = namespace\__loadF64($l1 + 208);
$t76 = namespace\__loadF64($l1 + 232);
$t77 = namespace\__loadF64($l1 + 240);
$t78 = namespace\__loadF64($l1 + 248);
$t79 = namespace\__loadF64($l1 + 256);
$t80 = namespace\__loadF64($l1 + 216);
$t81 = namespace\__loadF64($l1 + 224);
F1753::run($l0, $l10, ($l2 + 432) & 0xFFFFFFFF, $t71, $t72, $t73, $t74, $t75, $t76, $t77, $t78, $t79, $t80, $t81);
if ((($l4 < 1))) { goto B29; }
namespace\f64(($l2 + 432) & 0xFFFFFFFF);
goto B29;
B52:
$l9 = ((($l2 + 536) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l6 = ((($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l3;
$l4 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l4))) { goto B327; }
if ((((((((namespace\__loadI328U($l5)) & 223) + 4294967231) & 0xFFFFFFFF) & 255) <= 25))) { goto B326; }
$l6 = $l4;
B327:
namespace\f67(($l2 + 224) & 0xFFFFFFFF, $l7, $l3, $l6);
$l3 = (namespace\__loadI64($l2 + 240));
namespace\__storeI64($l2 + 424, $l3);
namespace\__storeI64($l2 + 416, (namespace\__loadI64($l2 + 232)));
namespace\__storeI64($l2 + 408, (namespace\__loadI64($l2 + 224)));
F670::run(($l2 + 200) & 0xFFFFFFFF, ($l2 + 408) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 216));
namespace\__storeI64($l2 + 848, $l4);
namespace\__storeI64($l2 + 840, (namespace\__loadI64($l2 + 208)));
namespace\__storeI64($l2 + 832, (namespace\__loadI64($l2 + 200)));
if ((($l3 < 1))) { goto B351; }
namespace\f64(($l2 + 408) & 0xFFFFFFFF);
B351:
$l3 = (namespace\__loadI64($l1 + 128));
$t94 = namespace\__loadI64($l1 + 120);
$l5 = (int)(($l3 < -6917529027641081856));
if ((!namespace\__ltu64($l6, (($l5) ? (((($l3 >> 56) & 255)) & 31) : $t94)))) { goto B323; }
$t96 = namespace\__loadI32($l7);
$t97 = ($l5) ? $l7 : $t96;
$l5 = ($l6 & 0xFFFFFFFF);
if ((((namespace\__loadI328U((($t97 + $l5) & 0xFFFFFFFF))) !== 40))) { goto B323; }
$l12 = (namespace\f63(1224552, ($l2 + 832) & 0xFFFFFFFF));
if ((($l4 < 1))) { goto B370; }
namespace\f64(($l2 + 832) & 0xFFFFFFFF);
B370:
if (((($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) > namespace\__s32(4294967295)))) { goto B375; }
namespace\__storeI328($l0, 0);
goto B29;
B375:
if (($l12)) { goto B382; }
$l4 = (namespace\__loadI64($l1 + 168));
$l6 = (\is_int($v64 = $l4 + 7) ? $v64 : namespace\__add64($l4, 7));
if (((($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B381; }
$l3 = (namespace\__loadI64($l1 + 128));
$t107 = namespace\__loadI64($l1 + 120);
$l5 = (int)(($l3 < -6917529027641081856));
$l3 = ($l5) ? (((($l3 >> 56) & 255)) & 31) : $t107;
$t108 = namespace\__loadI32($l1 + 112);
$l5 = ((((($l4 & 0xFFFFFFFF)) + (($l5) ? $l7 : $t108)) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l4 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI64($l1 + 168, $l4);
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B398; }
$t111 = ((namespace\__loadI328U($l5)) + 4294967255) & 0xFFFFFFFF;
if ($t111 === 0) { goto B398; } elseif ($t111 === 1) { goto B404; } elseif ($t111 === 2) { goto B404; } elseif ($t111 === 3) { goto B398; } else { goto B404; }
B404:
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B398:
namespace\f67(($l2 + 40) & 0xFFFFFFFF, $l7, $l6, $l4);
namespace\__storeI64($l2 + 960, (namespace\__loadI64($l2 + 56)));
namespace\__storeI64($l2 + 952, (namespace\__loadI64($l2 + 48)));
namespace\__storeI64($l2 + 944, (namespace\__loadI64($l2 + 40)));
namespace\f704(($l2 + 920) & 0xFFFFFFFF, ($l2 + 944) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 960)) < 1))) { goto B422; }
namespace\f64(($l2 + 944) & 0xFFFFFFFF);
B422:
$l13 = (namespace\__loadI64($l2 + 936));
$l9 = (namespace\__loadI32($l2 + 920));
$l4 = (namespace\__loadI64($l2 + 928));
if ((($l4 === 2))) { goto B432; }
namespace\f344($l9, $l4, $l13);
namespace\__storeI328($l0, 0);
goto B29;
B432:
if ((((namespace\__loadI328U($l1)) === 0))) { goto B309; }
$l5 = ($l9 + 24) & 0xFFFFFFFF;
$l14 = 0;
$l4 = (namespace\__loadI64($l1 + 56));
$t124 = namespace\__loadI64($l1 + 48);
$l3 = namespace\__add64(((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t124), -4);
if ((((2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B447; }
$l8 = ($l1 + 40) & 0xFFFFFFFF;
$t126 = ($l3 & 0xFFFFFFFF);
if ($t126 === 0) { goto B457; } elseif ($t126 === 1) { goto B456; } elseif ($t126 === 2) { goto B455; } else { goto B457; }
B457:
$t127 = namespace\__loadI32($l8);
if ((((namespace\__loadI32(((($l4 < -6917529027641081856)) ? $l8 : $t127))) !== 1952867692))) { goto B447; }
$l15 = 1;
goto B446;
B456:
$t130 = namespace\__loadI32($l8);
if (((namespace\f21((($l4 < -6917529027641081856)) ? $l8 : $t130, 1051657, 5)))) { goto B447; }
$l15 = 1;
$l14 = 1;
goto B446;
B455:
$t133 = namespace\__loadI32($l8);
$l14 = (int)(((namespace\f21((($l4 < -6917529027641081856)) ? $l8 : $t133, 1055137, 6)) === 0));
B447:
$l15 = 0;
B446:
$t135 = namespace\__loadI32($l5);
$l4 = (namespace\__loadI64((($l9 + 40) & 0xFFFFFFFF)));
$l12 = (int)(($l4 < -6917529027641081856));
$l8 = ($l12) ? $l5 : $t135;
$t137 = namespace\__loadI64((($l9 + 32) & 0xFFFFFFFF));
$l4 = ($l12) ? (((($l4 >> 56) & 255)) & 31) : $t137;
$l3 = (\is_int($v64 = $l4 + -5) ? $v64 : namespace\__add64($l4, -5));
if ((((1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B487; }
$t139 = ($l3 & 0xFFFFFFFF);
if ($t139 === 0) { goto B493; } elseif ($t139 === 1) { goto B494; } else { goto B493; }
B494:
if (((namespace\f21($l8, 1053570, 6)))) { goto B487; }
$l10 = 0.5;
goto B310;
B493:
if ((((namespace\f21($l8, 1050812, 5)) === 0))) { goto B311; }
B487:
if ((($l4 !== (($l15) ? 4 : 3)))) { goto B508; }
if ((((namespace\f21($l8, ($l15) ? 1051826 : 1054172, ($l4 & 0xFFFFFFFF))) === 0))) { goto B311; }
B508:
if ((($l4 === 3))) { goto B314; }
goto B313;
B382:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
namespace\__storeI64($l1 + 168, $l6);
if ((($l12 > 3))) { goto B523; }
$l4 = (namespace\__loadI64($l1 + 128));
$t150 = namespace\__loadI64($l1 + 120);
$l8 = (int)(($l4 < -6917529027641081856));
$l3 = ($l8) ? (((($l4 >> 56) & 255)) & 31) : $t150;
$t151 = namespace\__loadI32($l1 + 112);
$l5 = ((($l5 + (($l8) ? $l7 : $t151)) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l4 = $l6;
$l8 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B536; }
if (((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) < namespace\__s32(1)))) { goto B536; }
$t155 = ((namespace\__loadI328U($l5)) + 4294967256) & 0xFFFFFFFF;
if ($t155 === 0) { goto B545; } elseif ($t155 === 1) { goto B544; } else { goto B543; }
B545:
$l16 = ($l8 + 1) & 0xFFFFFFFF;
if (((($l16 >= 0x80000000 ? $l16 - 0x100000000 : $l16) < ($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8)))) { goto B521; }
$l8 = $l16;
goto B543;
B544:
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
if ((($l8 === 0))) { goto B535; }
B543:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
namespace\__storeI64($l1 + 168, $l4);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
B536:
if ((($l8 === 0))) { goto B535; }
namespace\__storeI328($l0, 0);
goto B29;
B535:
namespace\f67(($l2 + 104) & 0xFFFFFFFF, $l7, $l6, $l4);
$l4 = (namespace\__loadI64($l2 + 120));
namespace\__storeI64($l2 + 400, $l4);
namespace\__storeI64($l2 + 392, (namespace\__loadI64($l2 + 112)));
namespace\__storeI64($l2 + 384, (namespace\__loadI64($l2 + 104)));
namespace\f65(($l2 + 80) & 0xFFFFFFFF, ($l2 + 384) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 96));
namespace\__storeI64($l2 + 824, $l3);
namespace\__storeI64($l2 + 816, (namespace\__loadI64($l2 + 88)));
namespace\__storeI64($l2 + 808, (namespace\__loadI64($l2 + 80)));
if ((($l4 < 1))) { goto B587; }
namespace\f64(($l2 + 384) & 0xFFFFFFFF);
B587:
$t166 = namespace\__loadI64($l1 + 168);
$l4 = (\is_int($v64 = $t166 + 1) ? $v64 : namespace\__add64($t166, 1));
if ((($l4 === 0))) { goto B522; }
namespace\__storeI64($l1 + 168, $l4);
F886::run(($l2 + 64) & 0xFFFFFFFF, ($l2 + 808) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 64)) !== 1))) { goto B598; }
$l10 = (namespace\__loadF64($l2 + 72));
if ((($l3 < 1))) { goto B604; }
namespace\f64(($l2 + 808) & 0xFFFFFFFF);
B604:
$l10 = namespace\__fdiv(($l10 * (3.141592653589793)), (180.0));
goto B315;
B598:
$l5 = ((namespace\__loadI32($l1 + 264)) + 1) & 0xFFFFFFFF;
if (($l5)) { goto B612; }
namespace\f45(1971883119, 338);
namespace\__trap();
B612:
namespace\__storeI64($l9, (namespace\__loadI64($l2 + 808)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l2 + 816)));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l2 + 824)));
namespace\__storeI328($l2 + 624, 0);
namespace\__storeI328($l2 + 536, 0);
$l10 = (namespace\__loadF64($l1 + 176));
$l11 = (namespace\__loadF64($l1 + 256));
$l17 = (namespace\__loadF64($l1 + 248));
$l18 = (namespace\__loadF64($l1 + 240));
$l19 = (namespace\__loadF64($l1 + 232));
$l20 = (namespace\__loadF64($l1 + 224));
$l21 = (namespace\__loadF64($l1 + 216));
$l22 = (namespace\__loadF64($l1 + 208));
$l23 = (namespace\__loadF64($l1 + 200));
$l24 = (namespace\__loadF64($l1 + 192));
$l25 = (namespace\__loadF64($l1 + 184));
namespace\__storeI64($l2 + 704, 0);
namespace\__storeF64($l2 + 720, $l25);
namespace\__storeF64($l2 + 728, $l24);
namespace\__storeF64($l2 + 736, $l23);
namespace\__storeF64($l2 + 744, $l22);
namespace\__storeF64($l2 + 752, $l21);
namespace\__storeF64($l2 + 760, $l20);
namespace\__storeF64($l2 + 768, $l19);
namespace\__storeF64($l2 + 776, $l18);
namespace\__storeF64($l2 + 784, $l17);
namespace\__storeF64($l2 + 792, $l11);
namespace\__storeF64($l2 + 712, $l10);
namespace\__storeI64($l2 + 680, (namespace\__loadI64($l1 + 144)));
namespace\__storeI64($l2 + 672, (namespace\__loadI64($l1 + 136)));
namespace\__storeI64($l2 + 696, (namespace\__loadI64($l1 + 160)));
namespace\__storeI64($l2 + 688, (namespace\__loadI64($l1 + 152)));
namespace\__storeI328($l2 + 804, (namespace\__loadI328U($l1 + 268)));
namespace\__storeI32($l2 + 800, $l5);
F1002::run(($l2 + 968) & 0xFFFFFFFF, ($l2 + 536) & 0xFFFFFFFF);
F1003::run(($l2 + 536) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l2 + 968)) === 1))) { goto B316; }
namespace\__storeI328($l0, 0);
goto B29;
B523:
if ((($l12 !== 7))) { goto B692; }
F1746::run($l1);
$l4 = (namespace\__loadI64($l1 + 128));
$t197 = namespace\__loadI64($l1 + 120);
$l9 = (int)(($l4 < -6917529027641081856));
$l3 = ($l9) ? (((($l4 >> 56) & 255)) & 31) : $t197;
$l6 = (namespace\__loadI64($l1 + 168));
$l5 = ($l6 & 0xFFFFFFFF);
$l4 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B705; }
$t200 = namespace\__loadI32($l7);
$l8 = (namespace\__loadI328U((((($l9) ? $l7 : $t200) + $l5) & 0xFFFFFFFF)));
if ((((((($l8 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26))) { goto B710; }
if ((($l8 !== 45))) { goto B705; }
B710:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((($l4 === 0))) { goto B681; }
namespace\__storeI64($l1 + 168, $l4);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
B705:
namespace\f67(($l2 + 176) & 0xFFFFFFFF, $l7, $l6, $l4);
$l4 = (namespace\__loadI64($l2 + 192));
namespace\__storeI64($l2 + 376, $l4);
namespace\__storeI64($l2 + 368, (namespace\__loadI64($l2 + 184)));
namespace\__storeI64($l2 + 360, (namespace\__loadI64($l2 + 176)));
F670::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 360) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 168));
namespace\__storeI64($l2 + 528, $l3);
namespace\__storeI64($l2 + 520, (namespace\__loadI64($l2 + 160)));
namespace\__storeI64($l2 + 512, (namespace\__loadI64($l2 + 152)));
if ((($l4 < 1))) { goto B743; }
namespace\f64(($l2 + 360) & 0xFFFFFFFF);
B743:
F1746::run($l1);
$l5 = (namespace\f63(1224576, ($l2 + 512) & 0xFFFFFFFF));
if ((($l3 < 1))) { goto B751; }
namespace\f64(($l2 + 512) & 0xFFFFFFFF);
B751:
$l8 = 0;
if (((($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) < namespace\__s32(0)))) { goto B757; }
$l4 = (namespace\__loadI64($l1 + 168));
$l3 = (namespace\__loadI64($l1 + 128));
$t217 = namespace\__loadI64($l1 + 120);
$l9 = (int)(($l3 < -6917529027641081856));
if ((!namespace\__ltu64($l4, (($l9) ? (((($l3 >> 56) & 255)) & 31) : $t217)))) { goto B757; }
$t219 = namespace\__loadI32($l7);
$l8 = (int)(((namespace\__loadI328U((((($l9) ? $l7 : $t219) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 44));
$l6 = ($l8) ? ((\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1))) : $l6;
$l8 = ($l8) ? $l5 : 0;
B757:
namespace\__storeI64($l1 + 168, $l6);
$l5 = ((namespace\__loadI32($l1 + 264)) + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B682; }
namespace\__storeI32($l1 + 264, $l5);
F1002::run(($l2 + 968) & 0xFFFFFFFF, $l1);
if ((((namespace\__loadI328U($l2 + 968)) !== 1))) { goto B781; }
$l16 = (namespace\__loadI328U($l2 + 992));
$l18 = (namespace\__loadF64($l2 + 984));
$l17 = (namespace\__loadF64($l2 + 976));
namespace\__storeI32($l2 + 507, (namespace\__loadI32($l2 + 996)));
namespace\__storeI32($l2 + 504, (namespace\__loadI32($l2 + 993)));
F1746::run($l1);
$l15 = 1;
$l10 = 0.0;
$l11 = 1.0;
$l12 = 0;
$l4 = (namespace\__loadI64($l1 + 168));
$l3 = (namespace\__loadI64($l1 + 128));
$t232 = namespace\__loadI64($l1 + 120);
$l5 = (int)(($l3 < -6917529027641081856));
if ((!namespace\__ltu64($l4, (($l5) ? (((($l3 >> 56) & 255)) & 31) : $t232)))) { goto B802; }
$t234 = namespace\__loadI32($l7);
if ((((namespace\__loadI328U((((($l5) ? $l7 : $t234) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 44))) { goto B802; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
namespace\__storeI64($l1 + 168, $l4);
F1002::run(($l2 + 968) & 0xFFFFFFFF, $l1);
$l12 = 1;
if ((((namespace\__loadI328U($l2 + 968)) !== 1))) { goto B801; }
$l11 = (namespace\__loadF64($l2 + 976));
$l10 = (namespace\__loadF64($l2 + 984));
$l15 = (namespace\__loadI328U($l2 + 992));
B802:
$l5 = (namespace\__loadI32($l1 + 264));
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ((($l9 > $l5))) { goto B684; }
namespace\__storeI32($l1 + 264, $l9);
F1746::run($l1);
$l6 = (namespace\__loadI64($l1 + 168));
$l3 = (namespace\__loadI64($l1 + 128));
$t246 = namespace\__loadI64($l1 + 120);
$l5 = (int)(($l3 < -6917529027641081856));
if ((!namespace\__ltu64($l6, (($l5) ? (((($l3 >> 56) & 255)) & 31) : $t246)))) { goto B836; }
$t248 = namespace\__loadI32($l7);
if ((((namespace\__loadI328U((((($l5) ? $l7 : $t248) + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 41))) { goto B800; }
B836:
namespace\__storeI328($l0, 0);
goto B29;
B801:
$l5 = (namespace\__loadI32($l1 + 264));
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ((($l7 <= $l5))) { goto B683; }
namespace\f45(1971883119, 565);
namespace\__trap();
B800:
namespace\__storeI64($l1 + 168, (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1)));
if ((((($l12 | $l16) & 1) === 0))) { goto B685; }
if ((($l15 ^ $l16) & 1)) { goto B685; }
if ((((namespace\__loadI328U($l1 + 268)) === 0))) { goto B866; }
namespace\f67(($l2 + 128) & 0xFFFFFFFF, $l7, $l4, $l6);
$l4 = (namespace\__loadI64($l2 + 144));
namespace\__storeI64($l2 + 496, $l4);
namespace\__storeI64($l2 + 488, (namespace\__loadI64($l2 + 136)));
namespace\__storeI64($l2 + 480, (namespace\__loadI64($l2 + 128)));
if (((((namespace\f341(($l2 + 480) & 0xFFFFFFFF, 1244088)) & 1) === 0))) { goto B879; }
if ((($l4 < 1))) { goto B878; }
namespace\f64(($l2 + 480) & 0xFFFFFFFF);
goto B878;
B879:
$l1 = (namespace\f341(($l2 + 480) & 0xFFFFFFFF, 1246584));
if ((($l4 < 1))) { goto B890; }
namespace\f64(($l2 + 480) & 0xFFFFFFFF);
B890:
if (((($l1 & 1) === 0))) { goto B866; }
B878:
namespace\__storeI328($l0 + 24, $l16);
namespace\__storeF64($l0 + 16, $l18);
namespace\__storeF64($l0 + 8, $l17);
namespace\__storeI328($l0, 1);
namespace\__storeI32($l0 + 25, (namespace\__loadI32($l2 + 504)));
namespace\__storeI32($l0 + 28, (namespace\__loadI32($l2 + 507)));
goto B29;
B866:
if ((($l10 == (0.0)))) { goto B908; }
if ((($l11 != (0.0)))) { goto B908; }
if ((($l17 != (0.0)))) { goto B908; }
namespace\__storeI328($l0 + 24, 0);
namespace\__storeF64($l0 + 16, (F1754::run($l8, $l18, $l10)));
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI328($l0, 1);
goto B29;
B908:
if ((($l11 == (0.0)))) { goto B922; }
if ((($l18 != (0.0)))) { goto B922; }
if ((($l10 != (0.0)))) { goto B922; }
namespace\__storeI328($l0 + 24, $l16 & 1);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, (F1754::run($l8, $l17, $l11)));
namespace\__storeI328($l0, 1);
goto B29;
B922:
namespace\__storeI328($l0, 0);
goto B29;
B781:
$l5 = (namespace\__loadI32($l1 + 264));
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ((($l7 <= $l5))) { goto B691; }
namespace\f45(1971883119, 511);
namespace\__trap();
B692:
namespace\__storeI64($l2 + 1000, 0);
namespace\__storeI64($l2 + 1008, 0);
namespace\__storeI64($l2 + 1016, 0);
$l5 = ((namespace\__loadI32($l1 + 264)) + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B686; }
namespace\__storeI32($l1 + 264, $l5);
$l5 = ($l2 + 976) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
F1002::run(($l2 + 968) & 0xFFFFFFFF, $l1);
if ((((namespace\__loadI328U($l2 + 968)) !== 1))) { goto B958; }
namespace\__storeI64($l2 + 960, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l2 + 952, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l2 + 944, (namespace\__loadI64($l5)));
$l8 = (namespace\f74(($l2 + 1000) & 0xFFFFFFFF, 24, 4097357247));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l2 + 960)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l2 + 952)));
namespace\__storeI64($l8, (namespace\__loadI64($l2 + 944)));
F1746::run($l1);
$l4 = (namespace\__loadI64($l1 + 168));
$l3 = (namespace\__loadI64($l1 + 128));
$t291 = namespace\__loadI64($l1 + 120);
$l8 = (int)(($l3 < -6917529027641081856));
if ((!namespace\__ltu64($l4, (($l8) ? (((($l3 >> 56) & 255)) & 31) : $t291)))) { goto B980; }
$t293 = namespace\__loadI32($l7);
$t295 = ((namespace\__loadI328U((((($l8) ? $l7 : $t293) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967255) & 0xFFFFFFFF;
if ($t295 === 0) { goto B957; } elseif ($t295 === 1) { goto B980; } elseif ($t295 === 2) { goto B980; } elseif ($t295 === 3) { goto B989; } else { goto B980; }
B989:
namespace\__storeI64($l1 + 168, (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1)));
continue 1;
B980:
break;
}
if ((($l12 > 13))) { goto B956; }
if ((((namespace\__loadI64($l2 + 1016)) === 0))) { goto B1002; }
namespace\f85((namespace\__loadI6432U($l2 + 1000)));
B1002:
$l5 = (namespace\__loadI32($l1 + 264));
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ((($l7 > $l5))) { goto B687; }
namespace\__storeI32($l1 + 264, $l7);
goto B321;
B958:
if ((((namespace\__loadI64($l2 + 1016)) === 0))) { goto B1017; }
namespace\f85((namespace\__loadI6432U($l2 + 1000)));
B1017:
$l5 = (namespace\__loadI32($l1 + 264));
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ((($l7 <= $l5))) { goto B322; }
namespace\f45(2048678623, 18);
namespace\__trap();
B957:
namespace\__storeI64($l1 + 168, (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1)));
B956:
$l5 = (namespace\__loadI32($l1 + 264));
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ((($l7 > $l5))) { goto B688; }
namespace\__storeI32($l1 + 264, $l7);
$l4 = (namespace\__loadI64($l2 + 1008));
if ((($l4 !== 0))) { goto B1040; }
if ((((namespace\__loadI64($l2 + 1016)) === 0))) { goto B321; }
namespace\f85((namespace\__loadI6432U($l2 + 1000)));
goto B321;
B1040:
$l6 = (namespace\__loadI64($l2 + 1016));
$l5 = (namespace\__loadI32($l2 + 1000));
$l13 = (namespace\__loadI64($l5 + 16));
$l11 = (namespace\__loadF64($l5 + 8));
$l10 = (namespace\__loadF64($l5));
$t319 = ($l12 + 4294967292) & 0xFFFFFFFF;
if ($t319 === 0) { goto B1072; } elseif ($t319 === 1) { goto B1071; } elseif ($t319 === 2) { goto B1070; } elseif ($t319 === 3) { goto B1062; } elseif ($t319 === 4) { goto B1069; } elseif ($t319 === 5) { goto B1069; } elseif ($t319 === 6) { goto B1064; } elseif ($t319 === 7) { goto B1068; } elseif ($t319 === 8) { goto B1067; } elseif ($t319 === 9) { goto B1066; } elseif ($t319 === 10) { goto B1063; } elseif ($t319 === 11) { goto B1062; } elseif ($t319 === 12) { goto B1062; } elseif ($t319 === 13) { goto B1065; } else { goto B1062; }
B1072:
if ((($l6 === 0))) { goto B1076; }
namespace\f85($l5);
B1076:
if ((($l4 !== 1))) { goto B1082; }
if (((($l13 & 0xFFFFFFFF)) & 1)) { goto B1081; }
B1082:
namespace\__storeI328($l0, 0);
goto B29;
B1081:
namespace\__storeI328($l0 + 24, 1);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, (F1755::run($l10)));
namespace\__storeI328($l0, 1);
goto B29;
B1071:
if (((((($l13 & 0xFFFFFFFF)) & 1) === 0))) { goto B1099; }
if ((((2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B1099; }
if (((((int)(($l10 <= (0.0)))) === 0))) { goto B1098; }
B1099:
if ((($l6 === 0))) { goto B1107; }
namespace\f85($l5);
B1107:
namespace\__storeI328($l0, 0);
goto B29;
B1098:
if ((($l4 !== 2))) { goto B1116; }
$l1 = (namespace\__loadI328U((($l5 + 40) & 0xFFFFFFFF)));
$l11 = (namespace\__loadF64((($l5 + 24) & 0xFFFFFFFF)));
if ((($l6 === 0))) { goto B1123; }
namespace\f85($l5);
B1123:
if (((($l1 & 1) === 0))) { goto B689; }
if ((($l11 <= (0.0)))) { goto B689; }
$t334 = F1756::run($l10);
$t335 = F1756::run($l11);
$l10 = namespace\__fdiv($t334, $t335);
goto B1115;
B1116:
if ((($l6 === 0))) { goto B1137; }
namespace\f85($l5);
B1137:
$l10 = (F1756::run($l10));
B1115:
namespace\__storeI328($l0 + 24, 1);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l10);
namespace\__storeI328($l0, 1);
goto B29;
B1070:
if ((($l6 === 0))) { goto B1151; }
namespace\f85($l5);
B1151:
if ((($l4 !== 1))) { goto B1157; }
if ((($l11 == (0.0)))) { goto B1156; }
B1157:
namespace\__storeI328($l0, 0);
goto B29;
B1156:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0, 1);
namespace\__storeF64($l0 + 8, \abs($l10));
namespace\__storeI328($l0 + 24, (($l13 & 0xFFFFFFFF)) & 1);
goto B29;
B1069:
if ((($l4 === 2))) { goto B1172; }
if ((($l6 === 0))) { goto B1175; }
namespace\f85($l5);
B1175:
namespace\__storeI328($l0, 0);
goto B29;
B1172:
$l1 = (namespace\__loadI328U((($l5 + 40) & 0xFFFFFFFF)));
$l17 = (namespace\__loadF64((($l5 + 32) & 0xFFFFFFFF)));
$l18 = (namespace\__loadF64((($l5 + 24) & 0xFFFFFFFF)));
if ((($l6 === 0))) { goto B1189; }
namespace\f85($l5);
B1189:
$l5 = ($l13 & 0xFFFFFFFF);
if (((($l5 & 1) === ($l1 & 1)))) { goto B1194; }
namespace\__storeI328($l0, 0);
goto B29;
B1194:
if ((($l17 == (0.0)))) { goto B1201; }
if ((($l18 != (0.0)))) { goto B1201; }
if ((($l10 == (0.0)))) { goto B690; }
B1201:
if ((($l18 == (0.0)))) { goto B1209; }
if ((($l11 != (0.0)))) { goto B1209; }
if ((($l17 != (0.0)))) { goto B1209; }
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0, 1);
namespace\__storeI328($l0 + 24, $l5 & 1);
$l11 = namespace\__fdiv($l10, $l18);
namespace\__storeF64($l0 + 8, $l10 - ($l18 * ((($l12 === 8)) ? (\floor($l11)) : (namespace\__ftrunc($l11)))));
goto B29;
B1209:
namespace\__storeI328($l0, 0);
goto B29;
B1068:
if ((($l6 === 0))) { goto B1226; }
namespace\f85($l5);
B1226:
if ((($l4 !== 1))) { goto B1232; }
if (((((($l13 & 0xFFFFFFFF)) & 1) === 0))) { goto B1232; }
if ((($l10 >= (0.0)))) { goto B1231; }
B1232:
namespace\__storeI328($l0, 0);
goto B29;
B1231:
namespace\__storeI328($l0 + 24, 1);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0, 1);
namespace\__storeF64($l0 + 8, sqrt($l10));
goto B29;
B1067:
if ((($l6 === 0))) { goto B1249; }
namespace\f85($l5);
B1249:
if ((($l4 !== 1))) { goto B1254; }
if ((($l11 != (0.0)))) { goto B1254; }
namespace\__storeI328($l0 + 24, 1);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0, 1);
namespace\__storeF64($l0 + 8, (($l10 > (0.0))) ? (1.0) : ((($l10 < (0.0))) ? (-1.0) : (0.0)));
goto B29;
B1254:
namespace\__storeI328($l0, 0);
goto B29;
B1066:
$l7 = (($l13 & 0xFFFFFFFF)) & 1;
$l1 = $l5;
$l10 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B1272; }
$t362 = namespace\__loadI328U((($l1 + 16) & 0xFFFFFFFF));
if ((($l7 !== $t362))) { goto B1271; }
if ((((namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF))) != (0.0)))) { goto B1271; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l11 = (namespace\__loadF64($l1));
$l10 = $l10 + ($l11 * $l11);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B1272:
if ((($l6 === 0))) { goto B1291; }
namespace\f85($l5);
B1291:
namespace\__storeI328($l0 + 24, $l7);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0, 1);
namespace\__storeF64($l0 + 8, sqrt($l10));
goto B29;
B1271:
if ((($l6 === 0))) { goto B1302; }
namespace\f85($l5);
B1302:
namespace\__storeI328($l0, 0);
goto B29;
B1065:
if (((($l4 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B320; }
$l4 = (namespace\__loadI64((($l5 + 64) & 0xFFFFFFFF)));
$l18 = (namespace\__loadF64((($l5 + 56) & 0xFFFFFFFF)));
$l19 = (namespace\__loadF64((($l5 + 48) & 0xFFFFFFFF)));
$l3 = (namespace\__loadI64((($l5 + 40) & 0xFFFFFFFF)));
$l20 = (namespace\__loadF64((($l5 + 32) & 0xFFFFFFFF)));
$l21 = (namespace\__loadF64((($l5 + 24) & 0xFFFFFFFF)));
if ((($l6 === 0))) { goto B1324; }
namespace\f85($l5);
B1324:
$l17 = (namespace\__loadF64($l1 + 192));
$l22 = $l10 + ((namespace\__fdiv($l11, (100.0))) * $l17);
$l23 = $l21 + ((namespace\__fdiv($l20, (100.0))) * $l17);
$l17 = $l19 + ((namespace\__fdiv($l18, (100.0))) * $l17);
if (((((int)(($l23 > $l17))) === 0))) { goto B1332; }
namespace\__storeI328($l0, 1);
$l1 = (int)(($l22 > $l17));
namespace\__storeI64($l0 + 24, ($l1) ? $l13 : $l4);
namespace\__storeF64($l0 + 16, ($l1) ? $l11 : $l18);
namespace\__storeF64($l0 + 8, ($l1) ? $l10 : $l19);
goto B29;
B1332:
namespace\__storeI328($l0, 1);
if (((((int)(($l23 < $l22))) === 0))) { goto B1345; }
namespace\__storeI64($l0 + 24, $l13);
namespace\__storeF64($l0 + 16, $l11);
namespace\__storeF64($l0 + 8, $l10);
goto B29;
B1345:
namespace\__storeI64($l0 + 24, $l3);
namespace\__storeF64($l0 + 16, $l20);
namespace\__storeF64($l0 + 8, $l21);
goto B29;
B1064:
if ((($l4 !== 2))) { goto B318; }
if (((($l13 & 0xFFFFFFFF)) & 1)) { goto B319; }
goto B318;
B1063:
if ((($l6 === 0))) { goto B1364; }
namespace\f85($l5);
B1364:
namespace\__storeI64($l0 + 24, $l13);
namespace\__storeF64($l0 + 16, $l11);
namespace\__storeF64($l0 + 8, $l10);
namespace\__storeI328($l0, 1);
goto B29;
B1062:
$l18 = (namespace\__loadF64($l1 + 192));
$l17 = $l10 + ((namespace\__fdiv($l11, (100.0))) * $l18);
$l7 = (int)(($l12 === 15));
$l8 = (int)(($l12 !== 16));
$l3 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = $l11;
$l20 = $l10;
$l19 = $l17;
$l1 = ($l5 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l3))) { goto B1392; }
$l10 = (namespace\__loadF64($l1));
$l11 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
$l17 = $l10 + ($l18 * (namespace\__fdiv($l11, (100.0))));
if ((($l7 === 0))) { goto B1391; }
if (((((int)(($l17 < $l19))) === 0))) { goto B1390; }
goto B1387;
B1392:
if ((($l6 === 0))) { goto B1406; }
namespace\f85($l5);
B1406:
namespace\__storeI64($l0 + 24, $l13);
namespace\__storeF64($l0 + 16, $l21);
namespace\__storeF64($l0 + 8, $l20);
namespace\__storeI328($l0, 1);
goto B29;
B1391:
if (($l8)) { goto B1390; }
if ((($l17 > $l19))) { goto B1387; }
B1390:
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B1387:
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l13 = (namespace\__loadI64($l1 + 16));
continue 1;
}
B691:
namespace\__storeI328($l0, 0);
namespace\__storeI32($l1 + 264, $l7);
goto B29;
B690:
namespace\__storeI328($l0 + 24, 0);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI328($l0, 1);
$l10 = namespace\__fdiv($l11, $l17);
namespace\__storeF64($l0 + 16, $l11 - ($l17 * ((($l12 === 8)) ? (\floor($l10)) : (namespace\__ftrunc($l10)))));
goto B29;
B689:
namespace\__storeI328($l0, 0);
goto B29;
B688:
namespace\f45(2048678623, 99);
namespace\__trap();
B687:
namespace\f45(2048678623, 87);
namespace\__trap();
B686:
namespace\f45(2048678623, 6);
namespace\__trap();
B685:
namespace\__storeI328($l0, 0);
goto B29;
B684:
namespace\f45(1971883119, 582);
namespace\__trap();
B683:
namespace\__storeI328($l0, 0);
namespace\__storeI32($l1 + 264, $l7);
goto B29;
B682:
namespace\f45(1971883119, 500);
namespace\__trap();
B681:
namespace\f45(1971883119, 440);
namespace\__trap();
B522:
namespace\f45(1971883119, 312);
namespace\__trap();
B521:
namespace\f45(1971883119, 262);
namespace\__trap();
B381:
namespace\f45(1109764972, 4);
namespace\__trap();
B326:
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B323:
namespace\__storeI64($l1 + 168, $l6);
$l8 = (namespace\f63(1224504, ($l2 + 832) & 0xFFFFFFFF));
if ((($l4 < 1))) { goto B1489; }
namespace\f64(($l2 + 832) & 0xFFFFFFFF);
B1489:
$l10 = 33554428.0;
$l7 = 1;
$l5 = 1;
$t395 = $l8;
if ($t395 === 0) { goto B1503; } elseif ($t395 === 1) { goto B1497; } elseif ($t395 === 2) { goto B1501; } elseif ($t395 === 3) { goto B1500; } else { goto B1502; }
B1503:
$l5 = (namespace\__loadI328U($l1 + 152));
$l8 = (namespace\__loadI328U($l1 + 268));
if (($l8)) { goto B1498; }
if (($l5 & 255)) { goto B1498; }
B1502:
$l7 = 0;
goto B1497;
B1501:
$l10 = 3.141592653589793;
goto B1499;
B1500:
$l10 = 2.718281828459045;
B1499:
$l5 = 1;
goto B1497;
B1498:
$l10 = (namespace\__loadF64($l1 + 160));
$l10 = ($l8) ? (($l5 & 255) ? $l10 : (0.0)) : $l10;
$l5 = 0;
B1497:
namespace\__storeI328($l0 + 24, $l5);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l10);
namespace\__storeI328($l0, $l7);
goto B29;
B322:
namespace\__storeI32($l1 + 264, $l7);
B321:
namespace\__storeI328($l0, 0);
goto B29;
B320:
if ((($l6 === 0))) { goto B1543; }
namespace\f85($l5);
B1543:
namespace\__storeI328($l0, 0);
goto B29;
B319:
if (((namespace\__loadI328U((($l5 + 40) & 0xFFFFFFFF))))) { goto B317; }
B318:
if ((($l6 === 0))) { goto B1555; }
namespace\f85($l5);
B1555:
namespace\__storeI328($l0, 0);
goto B29;
B317:
$l11 = (namespace\__loadF64((($l5 + 24) & 0xFFFFFFFF)));
if ((($l6 === 0))) { goto B1565; }
namespace\f85($l5);
B1565:
$l11 = (F1659::run($l10, $l11));
$l10 = \abs($l11);
if ((namespace\__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l10))[1])))) { goto B1571; }
if ((($l10 != (INF)))) { goto B1570; }
B1571:
namespace\__storeI328($l0, 0);
goto B29;
B1570:
namespace\__storeI328($l0 + 24, 1);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l11);
namespace\__storeI328($l0, 1);
goto B29;
B316:
if (((((namespace\__loadI328U($l2 + 992)) & 1) === 0))) { goto B1589; }
$l10 = (namespace\__loadF64($l2 + 976));
goto B315;
B1589:
namespace\__storeI328($l0, 0);
goto B29;
B315:
$t413 = ($l12 + 4294967295) & 0xFFFFFFFF;
if ($t413 === 0) { goto B1603; } elseif ($t413 === 1) { goto B1602; } else { goto B1601; }
B1603:
$l10 = (F219::run($l10));
goto B1600;
B1602:
$l10 = (F218::run($l10));
goto B1600;
B1601:
$l10 = (F1757::run($l10));
B1600:
namespace\__storeI328($l0 + 24, 1);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l10);
namespace\__storeI328($l0, 1);
goto B29;
B314:
if ((((namespace\f21($l8, 1059339, 3)) === 0))) { goto B312; }
B313:
if ((($l4 !== (($l15) ? 5 : 6)))) { goto B1628; }
if ((((namespace\f21($l8, ($l15) ? 1051657 : 1055137, ($l4 & 0xFFFFFFFF))) === 0))) { goto B312; }
B1628:
$l8 = 0;
if (((((namespace\f887($l5, 1246584)) & 1) === 0))) { goto B1636; }
$l3 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if (((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B1640; }
namespace\f67(($l2 + 16) & 0xFFFFFFFF, $l5, 0, $l3);
$l4 = (namespace\__loadI64($l2 + 32));
namespace\__storeI64($l2 + 1016, $l4);
namespace\__storeI64($l2 + 1008, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l2 + 1000, (namespace\__loadI64($l2 + 16)));
F889::run($l2, ($l2 + 1000) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l2 + 8));
$l3 = (namespace\__loadI64($l2));
if ((($l4 < 1))) { goto B1657; }
namespace\f64(($l2 + 1000) & 0xFFFFFFFF);
B1657:
if ((($l3 !== 1))) { goto B1636; }
$l10 = namespace\__fdiv((\unpack('e', \pack('q', $l6))[1]), (100.0));
goto B310;
B1640:
namespace\f45(1092094820, 59);
namespace\__trap();
B1636:
goto B308;
B312:
$l10 = 1.0;
goto B310;
B311:
$l10 = 0.0;
B310:
$l26 = ($l1 + 8) & 0xFFFFFFFF;
$l4 = (namespace\__loadI64($l9 + 16));
$t433 = namespace\__loadI64($l9 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t433;
$l12 = ($l6 & 0xFFFFFFFF);
$t434 = namespace\__loadI32($l9);
$l16 = ($l5) ? $l9 : $t434;
$l4 = (namespace\__loadI64($l1 + 72));
$t436 = namespace\__loadI32($l1 + 64);
$l5 = ((((((($l4 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF) + $t436) & 0xFFFFFFFF) + 4294967232) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B309; }
$l3 = (namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF)));
$t439 = namespace\__loadI64((($l5 + 8) & 0xFFFFFFFF));
$l8 = (int)(($l3 < -6917529027641081856));
if ((((($l8) ? (((($l3 >> 56) & 255)) & 31) : $t439) !== $l6))) { goto B1695; }
if ((($l6 === 0))) { goto B1694; }
$t442 = namespace\__loadI32($l5);
if ((((namespace\f21(($l8) ? $l5 : $t442, $l16, $l12)) === 0))) { goto B1694; }
B1695:
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l5 = ($l5 + 4294967232) & 0xFFFFFFFF;
continue 1;
B1694:
break;
}
if ((($l15 === 0))) { goto B1716; }
$t446 = namespace\__loadF64((($l5 + 24) & 0xFFFFFFFF));
$t447 = namespace\__loadF64((($l5 + 40) & 0xFFFFFFFF));
$t448 = namespace\__loadF64($l26);
$l10 = ($t446 + ($l10 * $t447)) - $t448;
goto B1715;
B1716:
$t449 = namespace\__loadF64((($l5 + 32) & 0xFFFFFFFF));
$t450 = namespace\__loadF64((($l5 + 48) & 0xFFFFFFFF));
$t451 = namespace\__loadF64($l1 + 16);
$l10 = ($t449 + ($l10 * $t450)) - $t451;
B1715:
if ((($l14 === 0))) { goto B1730; }
$l10 = (namespace\__loadF64((($l26 + (($l15) ? 16 : 24)) & 0xFFFFFFFF))) - $l10;
B1730:
$l11 = (namespace\__loadF64((($l5 + 32) & 0xFFFFFFFF)));
$l12 = (namespace\__loadI32((($l5 + 56) & 0xFFFFFFFF)));
$l8 = 1;
goto B308;
B309:
$l8 = 0;
B308:
namespace\f344($l9, 2, $l13);
namespace\__storeI328($l2 + 968, 0);
$l3 = (namespace\__loadI64($l1 + 168));
$l4 = (namespace\__loadI64($l1 + 128));
$t458 = namespace\__loadI64($l1 + 120);
$l5 = (int)(($l4 < -6917529027641081856));
if ((!namespace\__ltu64($l3, (($l5) ? (((($l4 >> 56) & 255)) & 31) : $t458)))) { goto B1749; }
$t460 = namespace\__loadI32($l7);
if ((((namespace\__loadI328U((((($l5) ? $l7 : $t460) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 44))) { goto B1749; }
namespace\__storeI64($l1 + 168, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)));
$l5 = ((namespace\__loadI32($l1 + 264)) + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B1748; }
namespace\__storeI32($l1 + 264, $l5);
F1002::run(($l2 + 968) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI32($l1 + 264));
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ((($l9 > $l5))) { goto B1747; }
namespace\__storeI32($l1 + 264, $l9);
B1749:
F1746::run($l1);
$l3 = (namespace\__loadI64($l1 + 168));
$l4 = (namespace\__loadI64($l1 + 128));
$t469 = namespace\__loadI64($l1 + 120);
if ((!namespace\__ltu64($l3, ((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t469)))) { goto B1778; }
$t471 = namespace\__loadI32($l7);
if ((((namespace\__loadI328U(((((($l4 < -6917529027641081856)) ? $l7 : $t471) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 41))) { goto B1777; }
B1778:
namespace\__storeI328($l0, 0);
goto B29;
B1777:
namespace\__storeI64($l1 + 168, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)));
if ((($l8 === 0))) { goto B1795; }
namespace\__storeF64($l1 + 104, $l11);
namespace\__storeI32($l1 + 96, $l12);
namespace\__storeI328($l1 + 88, 1);
namespace\__storeI328($l0 + 24, 0);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l10);
namespace\__storeI328($l0, 1);
goto B29;
B1795:
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l2 + 992)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 984)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 976)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 968)));
goto B29;
B1748:
namespace\f45(1109764972, 107);
namespace\__trap();
B1747:
namespace\f45(1109764972, 118);
namespace\__trap();
B51:
namespace\__storeI64($l1 + 168, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)));
$l5 = ((namespace\__loadI32($l1 + 264)) + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B1825; }
namespace\__storeI32($l1 + 264, $l5);
F1752::run(($l2 + 856) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI32($l1 + 264));
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ((($l7 > $l5))) { goto B1824; }
namespace\__storeI32($l1 + 264, $l7);
if ((($l9 !== 43))) { goto B1838; }
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l2 + 880)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 872)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 864)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 856)));
goto B29;
B1838:
if ((((namespace\__loadI328U($l2 + 856)) !== 1))) { goto B1851; }
namespace\__storeI328($l0, 1);
namespace\__storeI328($l0 + 24, (namespace\__loadI328U($l2 + 880)) & 1);
$t491 = namespace\__loadF64($l2 + 872);
namespace\__storeF64($l0 + 16, -$t491);
$t492 = namespace\__loadF64($l2 + 864);
namespace\__storeF64($l0 + 8, -$t492);
goto B29;
B1851:
namespace\__storeI328($l0, 0);
goto B29;
B1825:
namespace\f45(1971883119, 111);
namespace\__trap();
B1824:
namespace\f45(1971883119, 122);
namespace\__trap();
B29:
$__bloodpdfEngineG0 = ($l2 + 1024) & 0xFFFFFFFF;
}
}
