<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2013 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$t0 = namespace\__loadF64($l1 + 24);
$l9 = $l3 * $t0;
$t1 = namespace\__loadF64($l2 + 24);
$l10 = $l4 * $t1;
$l11 = $l9 + $l10;
if (((((int)(($l11 <= (0.0)))) === 0))) { goto B12; }
namespace\__fill($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, 0, 40);
goto B11;
B12:
$l10 = namespace\__fdiv($l10, $l11);
$l9 = namespace\__fdiv($l9, $l11);
$l11 = $l5 * $l11;
if ((($l6 > 3))) { goto B33; }
if ((($l6 !== 1))) { goto B32; }
B33:
F2016::run(($l8 + 440) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadF64($l8 + 456));
$l12 = (namespace\__loadF64($l8 + 448));
$l13 = (namespace\__loadF64($l8 + 440));
F2016::run(($l8 + 416) & 0xFFFFFFFF, $l2);
$l2 = 0;
$l14 = (namespace\__loadF64($l8 + 432));
$l15 = (namespace\__loadF64($l8 + 424));
$l16 = (namespace\__loadF64($l8 + 416));
$t11 = ($l6 + 4294967295) & 0xFFFFFFFF;
if ($t11 === 0) { goto B28; } elseif ($t11 === 1) { goto B9; } elseif ($t11 === 2) { goto B9; } elseif ($t11 === 3) { goto B31; } elseif ($t11 === 4) { goto B31; } elseif ($t11 === 5) { goto B30; } elseif ($t11 === 6) { goto B30; } elseif ($t11 === 7) { goto B29; } elseif ($t11 === 8) { goto B29; } elseif ($t11 === 9) { goto B27; } else { goto B9; }
B32:
F2017::run(($l8 + 632) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadF64($l8 + 648));
$l12 = (namespace\__loadF64($l8 + 640));
$l13 = (namespace\__loadF64($l8 + 632));
F2017::run(($l8 + 608) & 0xFFFFFFFF, $l2);
$l14 = (namespace\__loadF64($l8 + 624));
$l15 = (namespace\__loadF64($l8 + 616));
$l16 = (namespace\__loadF64($l8 + 608));
if (($l6)) { goto B71; }
namespace\__storeF64($l0 + 32, $l11);
namespace\__storeF64($l0 + 24, ($l9 * $l5) + ($l10 * $l14));
namespace\__storeF64($l0 + 16, ($l9 * $l12) + ($l10 * $l15));
namespace\__storeF64($l0 + 8, ($l9 * $l13) + ($l10 * $l16));
goto B11;
B71:
$l13 = (namespace\f290($l13, 0.0, 1.0));
$l12 = (namespace\f290($l12, 0.0, 1.0));
$l5 = (namespace\f290($l5, 0.0, 1.0));
$l16 = (namespace\f290($l16, 0.0, 1.0));
$l15 = (namespace\f290($l15, 0.0, 1.0));
$l14 = (namespace\f290($l14, 0.0, 1.0));
if ((($l6 !== 2))) { goto B93; }
F2018::run(($l8 + 512) & 0xFFFFFFFF, $l13, $l12, $l5);
F2018::run(($l8 + 488) & 0xFFFFFFFF, $l16, $l15, $l14);
$t26 = namespace\__loadF64($l8 + 512);
$l5 = (namespace\__loadF64($l8 + 520));
$t28 = namespace\__loadF64($l8 + 488);
$l12 = (namespace\__loadF64($l8 + 496));
$t30 = F2019::run($t26, (int)(($l5 <= (1.0E-7))), $t28, (int)(($l12 <= (1.0E-7))), $l3, $l4, $l7);
$t31 = namespace\__loadF64($l8 + 528);
$t32 = namespace\__loadF64($l8 + 504);
F2020::run(($l8 + 464) & 0xFFFFFFFF, $t30, ($l9 * $l5) + ($l10 * $l12), ($l9 * $t31) + ($l10 * $t32));
$l4 = (namespace\__loadF64($l8 + 480));
$l3 = (namespace\__loadF64($l8 + 472));
$l10 = (namespace\__loadF64($l8 + 464));
goto B92;
B93:
F2021::run(($l8 + 584) & 0xFFFFFFFF, $l13, $l12, $l5);
F2021::run(($l8 + 560) & 0xFFFFFFFF, $l16, $l15, $l14);
$t36 = namespace\__loadF64($l8 + 584);
$l5 = (namespace\__loadF64($l8 + 592));
$l12 = (namespace\__loadF64($l8 + 600));
$t39 = namespace\__loadF64($l8 + 560);
$l13 = (namespace\__loadF64($l8 + 568));
$l14 = (namespace\__loadF64($l8 + 576));
$t42 = F2019::run($t36, (int)((($l5 + $l12) >= (0.9999999))), $t39, (int)((($l13 + $l14) >= (0.9999999))), $l3, $l4, $l7);
F2022::run(($l8 + 536) & 0xFFFFFFFF, $t42, ($l9 * $l5) + ($l10 * $l13), ($l9 * $l12) + ($l10 * $l14));
$l4 = (namespace\__loadF64($l8 + 552));
$l3 = (namespace\__loadF64($l8 + 544));
$l10 = (namespace\__loadF64($l8 + 536));
B92:
namespace\__storeF64($l0 + 32, $l11);
namespace\__storeF64($l0 + 8, $l10);
namespace\__storeF64($l0 + 16, $l3);
namespace\__storeF64($l0 + 24, $l4);
goto B11;
B31:
F2023::run(($l8 + 80) & 0xFFFFFFFF, $l13, $l12, $l5);
$l5 = (namespace\__loadF64($l8 + 96));
$l12 = (namespace\__loadF64($l8 + 88));
$l13 = (namespace\__loadF64($l8 + 80));
F2023::run(($l8 + 56) & 0xFFFFFFFF, $l16, $l15, $l14);
$l14 = (namespace\__loadF64($l8 + 72));
$l15 = (namespace\__loadF64($l8 + 64));
$l16 = (namespace\__loadF64($l8 + 56));
if ((($l6 !== 4))) { goto B158; }
$l4 = ($l9 * $l5) + ($l10 * $l14);
$l3 = ($l9 * $l12) + ($l10 * $l15);
$l10 = ($l9 * $l13) + ($l10 * $l16);
goto B157;
B158:
F2024::run(($l8 + 32) & 0xFFFFFFFF, $l13, $l12, $l5, $l16, $l15, $l14, $l3, $l4, $l9, $l10, 1.0E-5, $l7);
$l4 = (namespace\__loadF64($l8 + 48));
$l3 = (namespace\__loadF64($l8 + 40));
$l10 = (namespace\__loadF64($l8 + 32));
B157:
F2025::run(($l8 + 8) & 0xFFFFFFFF, $l10, $l3, $l4);
$l4 = (namespace\__loadF64($l8 + 24));
$l3 = (namespace\__loadF64($l8 + 16));
$l10 = (namespace\__loadF64($l8 + 8));
goto B26;
B30:
F2026::run(($l8 + 176) & 0xFFFFFFFF, $l13, $l12, $l5);
$l5 = (namespace\__loadF64($l8 + 192));
$l12 = (namespace\__loadF64($l8 + 184));
$l13 = (namespace\__loadF64($l8 + 176));
F2026::run(($l8 + 152) & 0xFFFFFFFF, $l16, $l15, $l14);
$l14 = (namespace\__loadF64($l8 + 168));
$l15 = (namespace\__loadF64($l8 + 160));
$l16 = (namespace\__loadF64($l8 + 152));
if ((($l6 !== 6))) { goto B198; }
$l4 = ($l9 * $l5) + ($l10 * $l14);
$l3 = ($l9 * $l12) + ($l10 * $l15);
$l10 = ($l9 * $l13) + ($l10 * $l16);
goto B197;
B198:
F2024::run(($l8 + 128) & 0xFFFFFFFF, $l13, $l12, $l5, $l16, $l15, $l14, $l3, $l4, $l9, $l10, 1.0E-6, $l7);
$l4 = (namespace\__loadF64($l8 + 144));
$l3 = (namespace\__loadF64($l8 + 136));
$l10 = (namespace\__loadF64($l8 + 128));
B197:
F2027::run(($l8 + 104) & 0xFFFFFFFF, $l10, $l3, $l4);
$l4 = (namespace\__loadF64($l8 + 120));
$l3 = (namespace\__loadF64($l8 + 112));
$l10 = (namespace\__loadF64($l8 + 104));
goto B26;
B29:
F2028::run(($l8 + 248) & 0xFFFFFFFF, $l13, $l12, $l5);
F2028::run(($l8 + 224) & 0xFFFFFFFF, $l16, $l15, $l14);
$t72 = namespace\__loadF64($l8 + 248);
$t73 = namespace\__loadF64($l8 + 224);
$t74 = namespace\__loadF64($l8 + 256);
$t75 = namespace\__loadF64($l8 + 232);
$t76 = namespace\__loadF64($l8 + 264);
$t77 = namespace\__loadF64($l8 + 240);
F2029::run(($l8 + 200) & 0xFFFFFFFF, ($l9 * $t72) + ($l10 * $t73), ($l9 * $t74) + ($l10 * $t75), ($l9 * $t76) + ($l10 * $t77));
$l4 = (namespace\__loadF64($l8 + 216));
$l3 = (namespace\__loadF64($l8 + 208));
$l10 = (namespace\__loadF64($l8 + 200));
goto B26;
B28:
$l4 = ($l9 * $l5) + ($l10 * $l14);
$l3 = ($l9 * $l12) + ($l10 * $l15);
$l10 = ($l9 * $l13) + ($l10 * $l16);
goto B26;
B27:
F2028::run(($l8 + 392) & 0xFFFFFFFF, $l13, $l12, $l5);
F2028::run(($l8 + 368) & 0xFFFFFFFF, $l16, $l15, $l14);
$t81 = namespace\__loadF64($l8 + 392);
$t82 = namespace\__loadF64($l8 + 400);
$t83 = namespace\__loadF64($l8 + 408);
F2030::run(($l8 + 344) & 0xFFFFFFFF, $t81, $t82, $t83);
$t84 = namespace\__loadF64($l8 + 368);
$t85 = namespace\__loadF64($l8 + 376);
$t86 = namespace\__loadF64($l8 + 384);
F2030::run(($l8 + 320) & 0xFFFFFFFF, $t84, $t85, $t86);
$t87 = namespace\__loadF64($l8 + 344);
$t88 = namespace\__loadF64($l8 + 320);
$t89 = namespace\__loadF64($l8 + 352);
$t90 = namespace\__loadF64($l8 + 328);
$t91 = namespace\__loadF64($l8 + 360);
$t92 = namespace\__loadF64($l8 + 336);
F2031::run(($l8 + 296) & 0xFFFFFFFF, ($l9 * $t87) + ($l10 * $t88), ($l9 * $t89) + ($l10 * $t90), ($l9 * $t91) + ($l10 * $t92));
$t93 = namespace\__loadF64($l8 + 296);
$t94 = namespace\__loadF64($l8 + 304);
$t95 = namespace\__loadF64($l8 + 312);
F2029::run(($l8 + 272) & 0xFFFFFFFF, $t93, $t94, $t95);
$l4 = (namespace\__loadF64($l8 + 288));
$l3 = (namespace\__loadF64($l8 + 280));
$l10 = (namespace\__loadF64($l8 + 272));
B26:
namespace\__storeF64($l0 + 32, $l11);
namespace\__storeF64($l0 + 24, $l4);
namespace\__storeF64($l0 + 16, $l3);
namespace\__storeF64($l0 + 8, $l10);
$l6 = 0;
goto B10;
B11:
$l6 = 1;
B10:
namespace\__storeI328($l0 + 40, $l6);
$l2 = 1;
B9:
namespace\__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l8 + 656) & 0xFFFFFFFF;
}
}
