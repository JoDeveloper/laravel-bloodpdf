<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2174 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F2175::run(($l2 + 312) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 320));
if ((!namespace\__ltu64(((\is_int($v64 = $l3 + -6) ? $v64 : namespace\__add64($l3, -6))), -2))) { goto B15; }
$t2 = namespace\__loadI32($l2 + 312);
$t3 = namespace\__loadI64($l2 + 328);
namespace\f346($t2, $l3, $t3);
namespace\__storeI328($l0, 0);
goto B14;
B15:
namespace\__store24($l2 + 264, 0, 78, 1087388);
$l1 = (namespace\__loadI32($l2 + 312));
F884::run(($l2 + 216) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l2 + 232));
namespace\__storeI64($l2 + 256, $l4);
namespace\__storeI64($l2 + 248, (namespace\__loadI64($l2 + 224)));
namespace\__storeI64($l2 + 240, (namespace\__loadI64($l2 + 216)));
$l5 = (namespace\f63(($l2 + 264) & 0xFFFFFFFF, ($l2 + 240) & 0xFFFFFFFF));
if ((($l4 < 1))) { goto B42; }
namespace\f64(($l2 + 240) & 0xFFFFFFFF);
B42:
if (((($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) > namespace\__s32(4294967295)))) { goto B47; }
$t11 = namespace\__loadI64($l2 + 328);
namespace\f346($l1, $l3, $t11);
namespace\__storeI328($l0, 0);
goto B14;
B47:
F886::run(($l2 + 288) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l2 + 288)) === 1))) { goto B56; }
$t14 = namespace\__loadI64($l2 + 328);
namespace\f346($l1, $l3, $t14);
namespace\__storeI328($l0, 0);
goto B14;
B56:
$l6 = (namespace\__loadI328U($l2 + 304));
$l7 = (namespace\__loadF64($l2 + 296));
F886::run(($l2 + 288) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l2 + 288)) === 1))) { goto B70; }
$t19 = namespace\__loadI64($l2 + 328);
namespace\f346($l1, $l3, $t19);
namespace\__storeI328($l0, 0);
goto B14;
B70:
$l8 = (namespace\__loadI328U($l2 + 304));
$l9 = (namespace\__loadF64($l2 + 296));
F886::run(($l2 + 288) & 0xFFFFFFFF, ($l1 + 72) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l2 + 288)) === 1))) { goto B84; }
$t24 = namespace\__loadI64($l2 + 328);
namespace\f346($l1, $l3, $t24);
namespace\__storeI328($l0, 0);
goto B14;
B84:
$l10 = (namespace\__loadI328U($l2 + 304));
$l11 = (namespace\__loadF64($l2 + 296));
if ((($l3 !== 5))) { goto B98; }
F2176::run(($l2 + 200) & 0xFFFFFFFF, ($l1 + 96) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 208));
$l4 = (namespace\__loadI64($l2 + 200));
$t30 = namespace\__loadI64($l2 + 328);
namespace\f346($l1, 5, $t30);
if ((($l4 === 1))) { goto B97; }
namespace\__storeI328($l0, 0);
goto B14;
B98:
$t32 = namespace\__loadI64($l2 + 328);
namespace\f346($l1, $l3, $t32);
$l3 = 4607182418800017408;
B97:
$l11 = ($l10 & 1) ? (namespace\__fdiv($l11, (100.0))) : $l11;
$l9 = ($l8 & 1) ? (namespace\__fdiv($l9, (100.0))) : $l9;
$l7 = ($l6 & 1) ? (namespace\__fdiv($l7, (100.0))) : $l7;
$t33 = $l5;
if ($t33 === 0) { goto B129; } elseif ($t33 === 1) { goto B128; } elseif ($t33 === 2) { goto B127; } elseif ($t33 === 3) { goto B126; } elseif ($t33 === 4) { goto B125; } elseif ($t33 === 5) { goto B124; } elseif ($t33 === 6) { goto B130; } elseif ($t33 === 7) { goto B130; } elseif ($t33 === 8) { goto B123; } else { goto B122; }
B130:
F2006::run(($l2 + 128) & 0xFFFFFFFF, $l7, $l9, $l11);
$l7 = (namespace\__loadF64($l2 + 128));
$l9 = (namespace\__loadF64($l2 + 136));
$l11 = (namespace\__loadF64($l2 + 144));
namespace\__storeI328($l0 + 40, 0);
namespace\__storeI64($l0 + 32, $l3);
namespace\__storeF64($l0 + 24, $l11);
namespace\__storeF64($l0 + 16, $l9);
namespace\__storeF64($l0 + 8, $l7);
namespace\__storeI328($l0, 1);
goto B14;
B129:
namespace\__storeI328($l0 + 40, 1);
namespace\__storeI64($l0 + 32, $l3);
namespace\__storeF64($l0 + 24, $l11);
namespace\__storeF64($l0 + 16, $l9);
namespace\__storeF64($l0 + 8, $l7);
namespace\__storeI328($l0, 1);
goto B14;
B128:
namespace\__storeI328($l0 + 40, 0);
namespace\__storeI64($l0 + 32, $l3);
namespace\__storeF64($l0 + 24, $l11);
namespace\__storeF64($l0 + 16, $l9);
namespace\__storeF64($l0 + 8, $l7);
namespace\__storeI328($l0, 1);
goto B14;
B127:
$l7 = (F1656::run($l7));
$l9 = (F1656::run($l9));
$l11 = (F1656::run($l11));
F2006::run(($l2 + 8) & 0xFFFFFFFF, (($l7 * (0.4865709486482162)) + ($l9 * (0.26566769316909306))) + ($l11 * (0.1982172852343625)), (($l7 * (0.2289745640697488)) + ($l9 * (0.6917385218365064))) + ($l11 * (0.079286914093745)), (($l7 * (0.0)) + ($l9 * (0.04511338185890264))) + ($l11 * (1.043944368900976)));
$l7 = (namespace\__loadF64($l2 + 8));
$l9 = (namespace\__loadF64($l2 + 16));
$l11 = (namespace\__loadF64($l2 + 24));
namespace\__storeI328($l0 + 40, 0);
namespace\__storeI64($l0 + 32, $l3);
namespace\__storeF64($l0 + 24, $l11);
namespace\__storeF64($l0 + 16, $l9);
namespace\__storeF64($l0 + 8, $l7);
namespace\__storeI328($l0, 1);
goto B14;
B126:
if (((((int)(($l7 < (0.0)))) === 0))) { goto B121; }
$t44 = F1657::run(-$l7, 2.19921875);
$l7 = -$t44;
goto B120;
B125:
$l7 = (F2185::run($l7));
$l9 = (F2185::run($l9));
$l11 = (F2185::run($l11));
F2008::run(($l2 + 80) & 0xFFFFFFFF, (($l7 * (0.7977604896723027)) + ($l9 * (0.13518583717574031))) + ($l11 * (0.0313493495815248)), (($l7 * (0.2880711282292934)) + ($l9 * (0.7118432178101014))) + ($l11 * (8.565396060525902E-5)), (($l7 * (0.0)) + ($l9 * (0.0))) + ($l11 * (0.8251046025104601)));
$t48 = namespace\__loadF64($l2 + 80);
$t49 = namespace\__loadF64($l2 + 88);
$t50 = namespace\__loadF64($l2 + 96);
F2006::run(($l2 + 56) & 0xFFFFFFFF, $t48, $t49, $t50);
$l7 = (namespace\__loadF64($l2 + 56));
$l9 = (namespace\__loadF64($l2 + 64));
$l11 = (namespace\__loadF64($l2 + 72));
namespace\__storeI328($l0 + 40, 0);
namespace\__storeI64($l0 + 32, $l3);
namespace\__storeF64($l0 + 24, $l11);
namespace\__storeF64($l0 + 16, $l9);
namespace\__storeF64($l0 + 8, $l7);
namespace\__storeI328($l0, 1);
goto B14;
B124:
$l7 = (F2186::run($l7));
$l9 = (F2186::run($l9));
$l11 = (F2186::run($l11));
F2006::run(($l2 + 104) & 0xFFFFFFFF, (($l7 * (0.6369580483012914)) + ($l9 * (0.14461690358620832))) + ($l11 * (0.1688809751641721)), (($l7 * (0.2627002120112671)) + ($l9 * (0.6779980715188708))) + ($l11 * (0.05930171646986196)), (($l7 * (0.0)) + ($l9 * (0.028072693049087428))) + ($l11 * (1.060985057710791)));
$l7 = (namespace\__loadF64($l2 + 104));
$l9 = (namespace\__loadF64($l2 + 112));
$l11 = (namespace\__loadF64($l2 + 120));
namespace\__storeI328($l0 + 40, 0);
namespace\__storeI64($l0 + 32, $l3);
namespace\__storeF64($l0 + 24, $l11);
namespace\__storeF64($l0 + 16, $l9);
namespace\__storeF64($l0 + 8, $l7);
namespace\__storeI328($l0, 1);
goto B14;
B123:
F2008::run(($l2 + 176) & 0xFFFFFFFF, $l7, $l9, $l11);
$t60 = namespace\__loadF64($l2 + 176);
$t61 = namespace\__loadF64($l2 + 184);
$t62 = namespace\__loadF64($l2 + 192);
F2006::run(($l2 + 152) & 0xFFFFFFFF, $t60, $t61, $t62);
$l7 = (namespace\__loadF64($l2 + 152));
$l9 = (namespace\__loadF64($l2 + 160));
$l11 = (namespace\__loadF64($l2 + 168));
namespace\__storeI328($l0 + 40, 0);
namespace\__storeI64($l0 + 32, $l3);
namespace\__storeF64($l0 + 24, $l11);
namespace\__storeF64($l0 + 16, $l9);
namespace\__storeF64($l0 + 8, $l7);
namespace\__storeI328($l0, 1);
goto B14;
B122:
namespace\__storeI328($l0, 0);
goto B14;
B121:
$l7 = (F1657::run($l7, 2.19921875));
B120:
if (((((int)(($l9 < (0.0)))) === 0))) { goto B264; }
$t68 = F1657::run(-$l9, 2.19921875);
$l9 = -$t68;
goto B263;
B264:
$l9 = (F1657::run($l9, 2.19921875));
B263:
if (((((int)(($l11 < (0.0)))) === 0))) { goto B275; }
$t71 = F1657::run(-$l11, 2.19921875);
$l11 = -$t71;
goto B274;
B275:
$l11 = (F1657::run($l11, 2.19921875));
B274:
F2006::run(($l2 + 32) & 0xFFFFFFFF, (($l7 * (0.5766690429101305)) + ($l9 * (0.1855582379065463))) + ($l11 * (0.1882286462349947)), (($l7 * (0.29734497525053605)) + ($l9 * (0.6273635662554661))) + ($l11 * (0.07529145849399788)), (($l7 * (0.02703136138641234)) + ($l9 * (0.07068885253582723))) + ($l11 * (0.9913375368376388)));
$l7 = (namespace\__loadF64($l2 + 32));
$l9 = (namespace\__loadF64($l2 + 40));
$l11 = (namespace\__loadF64($l2 + 48));
namespace\__storeI328($l0 + 40, 0);
namespace\__storeI64($l0 + 32, $l3);
namespace\__storeF64($l0 + 24, $l11);
namespace\__storeF64($l0 + 16, $l9);
namespace\__storeF64($l0 + 8, $l7);
namespace\__storeI328($l0, 1);
B14:
$__bloodpdfEngineG0 = ($l2 + 336) & 0xFFFFFFFF;
}
}
