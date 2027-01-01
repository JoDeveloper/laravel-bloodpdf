<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1795 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l22 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 3840) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
if (((($l3 & 1) === 0))) { goto B19; }
F880::run(($l10 + 176) & 0xFFFFFFFF, $l0, $l2);
$l11 = (namespace\__loadI64($l10 + 176));
if (((($l11 & 255) === 1))) { goto B18; }
goto B17;
B19:
F881::run(($l10 + 192) & 0xFFFFFFFF, $l0, $l2);
$l11 = (namespace\__loadI64($l10 + 192));
if (((($l11 & 255) !== 1))) { goto B17; }
F1199::run($l0, $l2);
B18:
$l11 = (($l11 >> 32) & 4294967295);
$t5 = namespace\__loadI64($l0 + 264);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B40; }
$t7 = namespace\__loadI32($l0 + 256);
$l12 = ($l11 & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l10 + 712) & 0xFFFFFFFF, ($t7 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l10 + 712) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l10 + 3798)) !== 1))) { goto B50; }
if (((((namespace\__loadI328U($l10 + 3747)) & 255) !== 20))) { goto B49; }
B50:
namespace\f865(($l10 + 712) & 0xFFFFFFFF);
goto B17;
B49:
$l13 = ($l10 + 272) & 0xFFFFFFFF;
$l3 = ($l10 + 248) & 0xFFFFFFFF;
$t12 = namespace\__loadI32($l10 + 2856);
$l11 = (namespace\__loadI64($l10 + 2864));
F1195::run(($l10 + 152) & 0xFFFFFFFF, $l0, ($l10 + 712) & 0xFFFFFFFF, (($l11 === 0)) ? 1298688 : $t12, $l11, $l2);
namespace\__storeI64($l10 + 704, (namespace\__loadI64($l10 + 168)));
namespace\__storeI64($l10 + 696, (namespace\__loadI64($l10 + 160)));
namespace\__storeI64($l10 + 688, (namespace\__loadI64($l10 + 152)));
$t18 = ((namespace\__loadI328U($l10 + 3748)) + 4294967294) & 0xFFFFFFFF;
if ($t18 === 0) { goto B74; } elseif ($t18 === 1) { goto B75; } else { goto B73; }
B75:
namespace\f865(($l10 + 712) & 0xFFFFFFFF);
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l3, (namespace\__loadI64($l7)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l7 + 8)));
namespace\__storeI328($l10 + 208, 0);
$l11 = (namespace\__loadI64($l10 + 264));
if ((($l11 > 0))) { goto B89; }
if ((($l11 !== -5764607523034234880))) { goto B88; }
B89:
namespace\f73($l3);
B88:
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l10 + 704)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l10 + 696)));
namespace\__storeI64($l13, (namespace\__loadI64($l10 + 688)));
namespace\__storeI32($l10 + 328, $l2);
namespace\__storeI3216($l10 + 340, 1);
namespace\__storeI32($l10 + 332, $l12);
namespace\__storeI32($l10 + 336, 0);
namespace\__storeI64($l10 + 296, 0);
namespace\__storeI64($l10 + 304, 0);
namespace\__storeI64($l10 + 312, 0);
namespace\__storeI64($l10 + 320, 0);
F485::run(($l0 + 3200) & 0xFFFFFFFF, ($l10 + 208) & 0xFFFFFFFF);
goto B17;
B74:
namespace\f865(($l10 + 712) & 0xFFFFFFFF);
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l3, (namespace\__loadI64($l7)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l7 + 8)));
namespace\__storeI328($l10 + 208, 0);
$l11 = (namespace\__loadI64($l10 + 264));
if ((($l11 > 0))) { goto B125; }
if ((($l11 !== -5764607523034234880))) { goto B124; }
B125:
namespace\f73($l3);
B124:
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l10 + 704)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l10 + 696)));
namespace\__storeI64($l13, (namespace\__loadI64($l10 + 688)));
namespace\__storeI32($l10 + 328, $l2);
namespace\__storeI3216($l10 + 340, 1);
namespace\__storeI32($l10 + 332, $l12);
namespace\__storeI32($l10 + 336, 0);
namespace\__storeI64($l10 + 296, 0);
namespace\__storeI64($l10 + 304, 0);
namespace\__storeI64($l10 + 312, 0);
namespace\__storeI64($l10 + 320, 0);
F485::run(($l0 + 3176) & 0xFFFFFFFF, ($l10 + 208) & 0xFFFFFFFF);
goto B17;
B73:
$t37 = namespace\__loadI328U($l10 + 3767);
F1488::run(($l10 + 128) & 0xFFFFFFFF, ($l10 + 688) & 0xFFFFFFFF, $t37);
namespace\__storeI64($l10 + 680, (namespace\__loadI64($l10 + 144)));
namespace\__storeI64($l10 + 672, (namespace\__loadI64($l10 + 136)));
namespace\__storeI64($l10 + 664, (namespace\__loadI64($l10 + 128)));
if ((((namespace\__loadI64($l10 + 704)) < 1))) { goto B160; }
namespace\f64(($l10 + 688) & 0xFFFFFFFF);
B160:
F142::run(($l10 + 632) & 0xFFFFFFFF, ($l10 + 712) & 0xFFFFFFFF, $l5);
F143::run(($l10 + 600) & 0xFFFFFFFF, ($l10 + 712) & 0xFFFFFFFF);
F507::run(($l10 + 568) & 0xFFFFFFFF, ($l10 + 712) & 0xFFFFFFFF, $l5);
$l3 = $l4 & 1;
$l4 = (namespace\__loadI328U((((($l10 + 712) & 0xFFFFFFFF) + (($l3) ? 1632 : 1656)) & 0xFFFFFFFF)));
$l14 = (namespace\__loadF64((($l3) ? (($l10 + 576) & 0xFFFFFFFF) : (($l10 + 584) & 0xFFFFFFFF))));
$l13 = (namespace\__loadI328U((((($l10 + 712) & 0xFFFFFFFF) + (($l3) ? 1680 : 1608)) & 0xFFFFFFFF)));
$l15 = (namespace\__loadF64((($l3) ? (($l10 + 592) & 0xFFFFFFFF) : (($l10 + 568) & 0xFFFFFFFF))));
if ((($l3 === 0))) { goto B178; }
$l16 = (namespace\__loadF64($l10 + 656));
$l17 = (namespace\__loadF64($l10 + 640));
$l18 = (namespace\__loadF64($l10 + 624));
$l19 = ($l16 + $l17) + $l18;
$l6 = (namespace\__loadF64($l10 + 608));
$l11 = (namespace\__loadI64($l10 + 680));
$t53 = namespace\__loadI64($l10 + 672);
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t53) === 0))) { goto B191; }
F1541::run(($l10 + 528) & 0xFFFFFFFF, $l1, ($l10 + 664) & 0xFFFFFFFF, ($l10 + 712) & 0xFFFFFFFF);
goto B190;
B191:
namespace\__fill($__bloodpdfEngineM, ($l10 + 528) & 0xFFFFFFFF, 0, 40);
B190:
$l20 = $l19 + $l6;
namespace\f508(($l10 + 48) & 0xFFFFFFFF, ($l10 + 2160) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l10 + 48)) !== 1))) { goto B205; }
$t57 = namespace\__loadI328U($l10 + 3749);
$t58 = namespace\__loadI64($l10 + 56);
$l19 = (F509::run($t57, \unpack('e', \pack('q', $t58))[1], $l17, $l16, $l6, $l18));
goto B204;
B205:
$l19 = (namespace\__loadF64($l10 + 536));
B204:
namespace\f508(($l10 + 32) & 0xFFFFFFFF, ($l10 + 2736) & 0xFFFFFFFF, $l5);
$l21 = $l20 + $l19;
$l22 = $l21;
if ((((namespace\__loadI64($l10 + 32)) !== 1))) { goto B221; }
$t63 = namespace\__loadI328U($l10 + 3749);
$t64 = namespace\__loadI64($l10 + 40);
$t65 = F509::run($t63, \unpack('e', \pack('q', $t64))[1], $l17, $l16, $l6, $l18);
$l22 = $l20 + $t65;
B221:
namespace\f508(($l10 + 16) & 0xFFFFFFFF, ($l10 + 2232) & 0xFFFFFFFF, $l5);
$l19 = 1000000000.0;
if ((((namespace\__loadI64($l10 + 16)) !== 1))) { goto B232; }
$t68 = namespace\__loadI328U($l10 + 3749);
$t69 = namespace\__loadI64($l10 + 24);
$t70 = F509::run($t68, \unpack('e', \pack('q', $t69))[1], $l17, $l16, $l6, $l18);
$l19 = $l20 + $t70;
B232:
namespace\f508($l10, ($l10 + 2208) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l10)) !== 1))) { goto B242; }
$t73 = namespace\__loadI328U($l10 + 3749);
$t74 = namespace\__loadI64($l10 + 8);
$t75 = F509::run($t73, \unpack('e', \pack('q', $t74))[1], $l17, $l16, $l6, $l18);
$l5 = $l20 + $t75;
goto B36;
B242:
if ((((namespace\__loadI328U($l10 + 3750)) === 0))) { goto B252; }
$l5 = $l20;
goto B36;
B252:
$t78 = namespace\__loadF64($l10 + 528);
$l5 = $l20 + $t78;
if ((((namespace\__loadI328U($l10 + 2176)) === 0))) { goto B261; }
if ((($l5 < $l21))) { goto B261; }
if ((($l21 != $l21))) { goto B261; }
if ((($l5 == $l21))) { goto B269; }
$l5 = $l21;
goto B261;
B269:
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) | (\unpack('q', \pack('e', $l5))[1]))))[1];
B261:
if ((($l19 < $l5))) { goto B37; }
if ((($l5 != $l5))) { goto B37; }
if ((($l19 != $l5))) { goto B36; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l19))[1]))))[1];
goto B36;
B178:
$l16 = (namespace\__loadF64($l10 + 632));
$l17 = (namespace\__loadF64($l10 + 648));
$l18 = (namespace\__loadF64($l10 + 600));
$l21 = (namespace\__loadF64($l10 + 616));
$l20 = (($l16 + $l17) + $l18) + $l21;
namespace\f508(($l10 + 112) & 0xFFFFFFFF, ($l10 + 2736) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l10 + 112)) === 1))) { goto B39; }
namespace\f508(($l10 + 96) & 0xFFFFFFFF, ($l10 + 2184) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l10 + 96)) !== 1))) { goto B300; }
$t95 = namespace\__loadI328U($l10 + 3749);
$t96 = namespace\__loadI64($l10 + 104);
$t97 = F1188::run($t95, \unpack('e', \pack('q', $t96))[1], $l16, $l17, $l18, $l21);
$l22 = $l20 + $t97;
goto B38;
B300:
namespace\__storeI64($l10 + 520, (namespace\__loadI64($l0 + 1904)));
namespace\__storeI64($l10 + 512, (namespace\__loadI64($l0 + 1880)));
namespace\__storeI64($l10 + 504, (namespace\__loadI64($l0 + 1856)));
namespace\__storeI64($l10 + 496, (namespace\__loadI64($l0 + 1832)));
namespace\__storeI64($l10 + 488, (namespace\__loadI64($l0 + 1984)));
namespace\__storeI64($l10 + 480, (namespace\__loadI64($l0 + 1976)));
namespace\__storeI64($l10 + 472, (namespace\__loadI64($l0 + 1968)));
$l11 = (namespace\__loadI64($l0 + 3088));
F1532::run(($l10 + 368) & 0xFFFFFFFF, $l0, $l1, $l12, $l2, ($l10 + 664) & 0xFFFFFFFF, $l5, $l6, $l7, 0, 0.0, 0, 0.0);
F457::run(($l0 + 1752) & 0xFFFFFFFF, ($l10 + 472) & 0xFFFFFFFF);
F458::run(($l0 + 3080) & 0xFFFFFFFF, $l11);
$l22 = (namespace\__loadF64($l10 + 392));
$t107 = namespace\__loadI32($l10 + 400);
$t108 = namespace\__loadI64($l10 + 408);
$t109 = namespace\__loadI64($l10 + 416);
namespace\f473($t107, $t108, $t109);
goto B38;
B40:
namespace\f48(576290715, 24);
namespace\__trap();
B39:
$t110 = namespace\__loadI328U($l10 + 3749);
$t111 = namespace\__loadI64($l10 + 120);
$t112 = F1188::run($t110, \unpack('e', \pack('q', $t111))[1], $l16, $l17, $l18, $l21);
$l22 = $l20 + $t112;
B38:
namespace\f508(($l10 + 80) & 0xFFFFFFFF, ($l10 + 2280) & 0xFFFFFFFF, $l6);
$l19 = 1000000000.0;
if ((((namespace\__loadI64($l10 + 80)) !== 1))) { goto B347; }
$t115 = namespace\__loadI328U($l10 + 3749);
$t116 = namespace\__loadI64($l10 + 88);
$t117 = F1188::run($t115, \unpack('e', \pack('q', $t116))[1], $l16, $l17, $l18, $l21);
$l19 = $l20 + $t117;
B347:
namespace\f508(($l10 + 64) & 0xFFFFFFFF, ($l10 + 2256) & 0xFFFFFFFF, $l6);
$l5 = 0.0;
if ((((namespace\__loadI64($l10 + 64)) !== 1))) { goto B36; }
$t120 = namespace\__loadI328U($l10 + 3749);
$t121 = namespace\__loadI64($l10 + 72);
$t122 = F1188::run($t120, \unpack('e', \pack('q', $t121))[1], $l16, $l17, $l18, $l21);
$l5 = $l20 + $t122;
goto B36;
B37:
$l5 = $l19;
B36:
$l6 = $l5;
if ((($l5 > $l19))) { goto B370; }
$l6 = $l5;
if ((($l19 != $l19))) { goto B370; }
$l6 = $l19;
if ((($l5 != $l19))) { goto B370; }
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
B370:
$l0 = ($l10 + 232) & 0xFFFFFFFF;
$l16 = ($l4) ? $l14 : (0.0);
$l15 = ($l13) ? $l15 : (0.0);
$l3 = (int)(($l4 === 0));
$l7 = (int)(($l13 === 0));
$l14 = 0.0;
$l6 = (namespace\f372($l22, $l5, $l6));
$l20 = $l22 - $l20;
if (((((int)(($l20 >= (0.0)))) === 0))) { goto B389; }
$l14 = $l20;
if ((($l20 != (0.0)))) { goto B389; }
$l14 = 0.0;
B389:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l10 + 680)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l10 + 672)));
namespace\__storeI64($l0, (namespace\__loadI64($l10 + 664)));
$l11 = (namespace\__loadI64($l8));
$l20 = (namespace\__loadF64($l10 + 3568));
$l17 = (namespace\__loadF64($l10 + 3576));
$l0 = (namespace\__loadI32($l10 + 3704));
namespace\f865(($l10 + 712) & 0xFFFFFFFF);
namespace\__storeI32($l10 + 344, $l2);
namespace\__storeI64($l10 + 212, 0);
namespace\__storeI32($l10 + 208, 1097352);
namespace\__storeI64($l10 + 220, 0);
namespace\__storeI32($l10 + 228, 0);
namespace\__storeI3216($l10 + 356, 256);
namespace\__storeI32($l10 + 352, $l0);
namespace\__storeI32($l10 + 348, $l12);
namespace\__storeI328($l10 + 359, $l3);
namespace\__storeI328($l10 + 358, $l7);
namespace\__storeF64($l10 + 312, $l16);
namespace\__storeF64($l10 + 304, $l15);
namespace\__storeF64($l10 + 296, $l19);
namespace\__storeF64($l10 + 288, $l5);
namespace\__storeF64($l10 + 280, $l6);
namespace\__storeF64($l10 + 272, $l14);
namespace\__storeF64($l10 + 264, $l22);
namespace\__storeI64($l10 + 256, $l11);
namespace\__storeI3216($l10 + 360, 0);
namespace\__storeF64($l10 + 328, $l17);
namespace\__storeF64($l10 + 320, $l20);
namespace\__storeI64($l10 + 336, 0);
F1796::run($l9, ($l10 + 208) & 0xFFFFFFFF);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((($l11 === 0))) { goto B16; }
namespace\__storeI64($l8, $l11);
B17:
$__bloodpdfEngineG0 = ($l10 + 3840) & 0xFFFFFFFF;
return;
B16:
namespace\f45(576290715, 429);
namespace\__trap();
}
}
