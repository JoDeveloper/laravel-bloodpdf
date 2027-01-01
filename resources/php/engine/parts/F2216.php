<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2216 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l33 = 0.0;
$l18 = ($__bloodpdfEngineG0 - 2288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l18;
namespace\__fill($__bloodpdfEngineM, ($l18 + 1712) & 0xFFFFFFFF, 0, 480);
if ((($l8 >= 17))) { goto B21; }
$l19 = (namespace\__loadI64($l0 + 152));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B24; }
$l20 = ($l8 + 1) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32($l0 + 144));
$l1 = (namespace\__loadI32((((($l21 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
$l22 = ($l18 + 191) & 0xFFFFFFFF;
$l23 = (($l18 + 1712) & 0xFFFFFFFF) | 1;
$l24 = ($l18 + 912) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = $l1;
if ((($l8 === 4294967295))) { goto B21; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B43; }
$l25 = ($l21 + ((($l8 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = (namespace\__loadI32($l25 + 8));
$t9 = ((namespace\__loadI328U($l25 + 26)) + 4294967295) & 0xFFFFFFFF;
if ($t9 === 0) { goto B49; } elseif ($t9 === 1) { goto B50; } else { continue 1; }
B50:
F471::run(($l18 + 56) & 0xFFFFFFFF, $l0, $l8);
namespace\__storeI64($l18 + 744, (namespace\__loadI64($l18 + 72)));
namespace\__storeI64($l18 + 736, (namespace\__loadI64($l18 + 64)));
namespace\__storeI64($l18 + 728, (namespace\__loadI64($l18 + 56)));
F2212::run(($l18 + 32) & 0xFFFFFFFF, ($l18 + 728) & 0xFFFFFFFF);
$l26 = (namespace\__loadI64($l18 + 48));
$l27 = (namespace\__loadI64($l18 + 40));
$l8 = (namespace\__loadI32($l18 + 36));
$l25 = (namespace\__loadI32($l18 + 32));
if ((((namespace\__loadI64($l18 + 744)) < 1))) { goto B71; }
namespace\f64(($l18 + 728) & 0xFFFFFFFF);
B71:
namespace\__storeI32($l18 + 2268, $l8);
namespace\__storeI32($l18 + 2264, $l25);
namespace\__storeI64($l18 + 2280, $l26);
namespace\__storeI64($l18 + 2272, $l27);
if (((((($l26 < -6917529027641081856)) ? (((($l26 >> 56) & 255)) & 31) : $l27) === 0))) { goto B82; }
namespace\f65(($l18 + 8) & 0xFFFFFFFF, ($l18 + 2264) & 0xFFFFFFFF);
$l26 = (namespace\__loadI64($l18 + 24));
namespace\__storeI64($l18 + 2256, $l26);
$l27 = (namespace\__loadI64($l18 + 16));
namespace\__storeI64($l18 + 2248, $l27);
namespace\__storeI64($l18 + 2240, (namespace\__loadI64($l18 + 8)));
if (((((int)((((($l26 < -6917529027641081856)) ? (((($l26 >> 56) & 255)) & 31) : $l27) === 0))) === 0))) { goto B81; }
if ((($l26 < 1))) { goto B96; }
namespace\f64(($l18 + 2240) & 0xFFFFFFFF);
B96:
if ((((namespace\__loadI64($l18 + 2280)) < 1))) { goto B101; }
namespace\f64(($l18 + 2264) & 0xFFFFFFFF);
B101:
if ((((namespace\__loadI328U($l11)) === 0))) { continue 1; }
namespace\__storeI328($l12, 1);
continue 1;
B82:
if ((($l26 < 1))) { continue 1; }
namespace\f64(($l18 + 2264) & 0xFFFFFFFF);
continue 1;
B81:
$l28 = (namespace\f66(($l18 + 2264) & 0xFFFFFFFF, 1244232));
$l25 = (namespace\f887(($l18 + 2264) & 0xFFFFFFFF, 1244232));
if ((((namespace\__loadI64($l18 + 2280)) < 1))) { goto B122; }
namespace\f64(($l18 + 2264) & 0xFFFFFFFF);
B122:
$l8 = ($l18 + 2240) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l11)) !== 1))) { goto B129; }
$t36 = namespace\__loadI328U($l12);
if ((((($l28 | $t36) & 1) === 0))) { goto B129; }
namespace\__storeI64($l18 + 2232, 0);
namespace\__storeI32($l18 + 2220, 0);
namespace\__storeI32($l18 + 2216, 1093912);
namespace\__storeI64($l18 + 2224, 1);
namespace\f191(($l18 + 2240) & 0xFFFFFFFF, ($l18 + 2216) & 0xFFFFFFFF);
$l8 = ($l18 + 2216) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l18 + 2256)) < 1))) { goto B129; }
namespace\f64(($l18 + 2240) & 0xFFFFFFFF);
B129:
namespace\__storeI64($l18 + 2208, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l18 + 2200, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l18 + 2192, (namespace\__loadI64($l8)));
$l29 = (namespace\__loadF64($l9));
$t44 = namespace\__loadF64($l10);
$t45 = namespace\__loadI328U($l2 + 485);
F2213::run(($l18 + 1712) & 0xFFFFFFFF, $l0, $l5, ($l18 + 2192) & 0xFFFFFFFF, $l2, $l29, $t44, ($t45) ? $l7 : (0.0), $l16);
if ((((namespace\__loadI64($l18 + 2208)) < 1))) { goto B158; }
namespace\f64(($l18 + 2192) & 0xFFFFFFFF);
B158:
$l8 = $l25 & 1;
$l25 = (namespace\__loadI328U($l18 + 1712));
namespace\__copy($__bloodpdfEngineM, ($l18 + 184) & 0xFFFFFFFF, $l23, 471);
namespace\__fill($__bloodpdfEngineM, ($l18 + 1712) & 0xFFFFFFFF, 0, 472);
$l30 = (namespace\__loadF64($l18 + 2184));
if ((($l25 === 0))) { goto B171; }
namespace\__copy($__bloodpdfEngineM, ($l18 + 1248) & 0xFFFFFFFF, $l22, 464);
F2214::run($l13, ($l18 + 1248) & 0xFFFFFFFF, $l2);
B171:
namespace\__storeI328($l11, 1);
namespace\__storeI328($l12, $l8);
namespace\__storeF64($l9, $l29 + $l30);
continue 1;
B49:
F873::run(($l18 + 136) & 0xFFFFFFFF, $l0, $l8);
$l27 = (namespace\__loadI64($l18 + 152));
namespace\__storeI64($l18 + 720, $l27);
namespace\__storeI64($l18 + 712, (namespace\__loadI64($l18 + 144)));
namespace\__storeI64($l18 + 704, (namespace\__loadI64($l18 + 136)));
F1744::run(($l18 + 112) & 0xFFFFFFFF, ($l18 + 704) & 0xFFFFFFFF);
namespace\__storeI32($l18 + 684, 0);
$l26 = (namespace\__loadI64($l18 + 128));
namespace\__storeI64($l18 + 696, $l26);
$l31 = (namespace\__loadI64($l18 + 120));
namespace\__storeI64($l18 + 688, $l31);
$l28 = (namespace\__loadI32($l18 + 112));
namespace\__storeI32($l18 + 680, $l28);
if ((($l27 < 1))) { goto B201; }
namespace\f64(($l18 + 704) & 0xFFFFFFFF);
B201:
$l25 = 0;
$l32 = (int)(($l26 < -6917529027641081856));
if ((((($l32) ? (((($l26 >> 56) & 255)) & 31) : $l31) !== 5))) { goto B207; }
$l25 = (int)(((namespace\f21(($l32) ? (($l18 + 680) & 0xFFFFFFFF) : $l28, 1054911, 5)) === 0));
B207:
if ((($l26 < 1))) { goto B214; }
namespace\f64(($l18 + 680) & 0xFFFFFFFF);
B214:
if ((($l25 === 0))) { continue 1; }
if (((((F1897::run($l0, $l8)) & 1) === 0))) { continue 1; }
F2205::run(($l18 + 184) & 0xFFFFFFFF, $l2);
namespace\__copy($__bloodpdfEngineM, ($l18 + 752) & 0xFFFFFFFF, ($l18 + 184) & 0xFFFFFFFF, 496);
F1979::run(($l18 + 752) & 0xFFFFFFFF, $l0, $l8, $l3, $l4, $l6, 0);
if (((namespace\__loadI328U($l18 + 1238)))) { goto B42; }
$l29 = (namespace\__loadF64($l10));
$l30 = (namespace\__loadF64($l9));
$t68 = namespace\__loadF64($l18 + 1192);
F1893::run(($l18 + 96) & 0xFFFFFFFF, $l0, $l8, 1243920, $l3, $t68);
$l27 = (namespace\__loadI64($l18 + 104));
$l26 = (namespace\__loadI64($l18 + 96));
$t71 = namespace\__loadF64($l18 + 1192);
F1893::run(($l18 + 80) & 0xFFFFFFFF, $l0, $l8, 1243992, $l4, $t71);
$l31 = (namespace\__loadI64($l18 + 88));
$l25 = (int)(((namespace\__loadI64($l18 + 80)) === 1));
if (($l25)) { goto B245; }
if ((($l26 !== 1))) { goto B244; }
B245:
$t76 = namespace\__loadF64($l15);
F2215::run($l13, $l14, $t76, $l17);
$l30 = (($l26 === 1)) ? (\unpack('e', \pack('q', $l27))[1]) : $l30;
namespace\__storeF64($l15, $l30);
$l26 = (namespace\__loadI64($l24 + 16));
namespace\__storeI64($l18 + 176, $l26);
namespace\__storeI64($l18 + 160, (namespace\__loadI64($l24)));
namespace\__storeI64($l18 + 168, (namespace\__loadI64($l24 + 8)));
if ((($l26 > 0))) { goto B265; }
if ((($l26 !== -5764607523034234880))) { goto B264; }
B265:
namespace\f73(($l18 + 160) & 0xFFFFFFFF);
B264:
$l33 = \unpack('e', \pack('q', $l31))[1];
if ((((namespace\__loadI64($l14 + 16)) < 1))) { goto B274; }
namespace\f64($l14);
B274:
$l29 = ($l25) ? $l33 : $l29;
namespace\__storeI64($l14 + 16, (namespace\__loadI64($l18 + 176)));
namespace\__storeI64($l14 + 8, (namespace\__loadI64($l18 + 168)));
namespace\__storeI64($l14, (namespace\__loadI64($l18 + 160)));
namespace\__storeI328($l12, 0);
B244:
$t87 = namespace\__loadF64($l18 + 1192);
namespace\__storeF64($l9, (F1892::run($l0, $l8, 1243944, $l3, $t87)) + $l30);
$t89 = namespace\__loadF64($l18 + 1192);
namespace\__storeF64($l10, (F1892::run($l0, $l8, 1244016, $l4, $t89)) + $l29);
$t91 = namespace\__loadF64($l18 + 1168);
F2216::run($l0, $l8, ($l18 + 752) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l7 * $t91, $l20, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17);
F1569::run(($l18 + 752) & 0xFFFFFFFF);
continue 1;
B43:
namespace\f48(1530788020, 21);
namespace\__trap();
B42:
F1569::run(($l18 + 752) & 0xFFFFFFFF);
continue 1;
}
B24:
namespace\f48(1530788020, 9);
namespace\__trap();
B21:
$__bloodpdfEngineG0 = ($l18 + 2288) & 0xFFFFFFFF;
}
}
