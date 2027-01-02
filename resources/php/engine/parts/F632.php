<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F632 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l8 = ($__bloodpdfEngineG0 - 9952) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$t0 = namespace\__loadI64($l0 + 2872);
$l9 = (namespace\__loadI32($l0 + 3448));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B30; }
$l10 = 0;
if ((((namespace\__loadI328U($l1)) === 0))) { goto B27; }
$t5 = namespace\__loadI64($l0 + 1592);
$l11 = (namespace\__loadI32($l1 + 92));
if (((($l11 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B40; }
namespace\f48(1980276892, 25);
namespace\__trap();
B40:
if (((((namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l11 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3060)) & 6) === 2))) { goto B27; }
$t12 = ((namespace\__loadI328U($l1 + 114)) + 4294967295) & 0xFFFFFFFF;
if ($t12 === 0) { goto B27; } elseif ($t12 === 1) { goto B53; } elseif ($t12 === 2) { goto B27; } else { goto B53; }
B53:
$l9 = ((namespace\__loadI32($l0 + 2864)) + ((($l9 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = (namespace\__loadF64($l9 + 824));
$l13 = (namespace\__loadF64($l0 + 3432));
$l10 = 0;
$l11 = (namespace\__loadI32($l1 + 100));
if ((($l11 === 4294967295))) { goto B29; }
$t18 = namespace\__loadI64($l0 + 2848);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN)))) { goto B29; }
$l11 = ((namespace\__loadI32($l0 + 2840)) + ((($l11 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadF64($l11 + 632));
$l13 = (($l14 > (0.5))) ? $l14 : $l13;
$l15 = (namespace\__loadI64($l11 + 640));
$l16 = (int)((($l15 & 255) === 1));
$l17 = (((($l15 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B28;
B30:
namespace\f48(1980276892, 1);
namespace\__trap();
B29:
$l16 = 0;
$l17 = 0;
B28:
$l18 = $l12 - $l13;
if ((((\abs($l18)) <= (0.5)))) { goto B27; }
$l19 = (namespace\__loadF64($l9 + 832));
$l20 = ($l0 + 1328) & 0xFFFFFFFF;
$l21 = ($l0 + 2840) & 0xFFFFFFFF;
$l11 = ($l2 + 640) & 0xFFFFFFFF;
$l9 = (namespace\__loadI328U($l0 + 3499));
$l14 = 0.0;
$l13 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B101; }
$l14 = (namespace\__loadF64((($l11 + 4294967168) & 0xFFFFFFFF)));
if ((($l14 < (0.0)))) { goto B27; }
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l13 = $l13 + $l14;
$l14 = (namespace\__loadF64((($l11 + 4294967160) & 0xFFFFFFFF)));
$l9 = (namespace\__loadI328U($l11));
$l11 = ($l11 + 648) & 0xFFFFFFFF;
continue 1;
}
B101:
if ((((namespace\__loadI328U($l4)) === 0))) { goto B120; }
$l14 = (namespace\__loadF64($l4 + 8));
if ((($l14 < (0.0)))) { goto B27; }
$l13 = $l13 + $l14;
$l9 = (namespace\__loadI328U($l4 + 24));
$l14 = (namespace\__loadF64($l4 + 16));
B120:
$l22 = 1.0;
$l13 = $l12 - $l13;
if ((($l13 < (1.0)))) { goto B135; }
if ((($l13 != $l13))) { goto B135; }
$l22 = $l13;
if ((($l13 != (1.0)))) { goto B135; }
$l22 = 1.0;
B135:
if ((($l16 === 0))) { goto B152; }
$l11 = (namespace\__loadI328U($l0 + 664));
namespace\__storeI328($l0 + 664, 0);
if ((($l11 === 0))) { goto B152; }
$l11 = ($l0 + 672) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1128) & 0xFFFFFFFF, $l11, 656);
namespace\__fill($__bloodpdfEngineM, ($l8 + 2440) & 0xFFFFFFFF, 0, 5016);
namespace\__copy($__bloodpdfEngineM, ($l8 + 7928) & 0xFFFFFFFF, $l20, 312);
namespace\__fill($__bloodpdfEngineM, $l20, 0, 308);
namespace\__storeI64($l8 + 1696, 0);
namespace\__storeI64($l8 + 1704, 0);
namespace\__storeI64($l8 + 1712, 0);
namespace\__storeI64($l8 + 9896, (namespace\__loadI64($l0 + 1256)));
namespace\__storeI64($l8 + 9888, (namespace\__loadI64($l0 + 1248)));
namespace\__storeI64($l8 + 9880, (namespace\__loadI64($l0 + 1240)));
$l23 = ((($l8 + 1128) & 0xFFFFFFFF) + 280) & 0xFFFFFFFF;
namespace\__fill($__bloodpdfEngineM, $l23, 0, 128);
namespace\__copy($__bloodpdfEngineM, ($l8 + 8952) & 0xFFFFFFFF, ($l0 + 952) & 0xFFFFFFFF, 128);
$l24 = ($l8 + 1536) & 0xFFFFFFFF;
namespace\__fill($__bloodpdfEngineM, $l24, 0, 128);
namespace\__copy($__bloodpdfEngineM, ($l8 + 9080) & 0xFFFFFFFF, ($l0 + 1080) & 0xFFFFFFFF, 128);
namespace\__storeI328($l8 + 8776, 0);
namespace\__storeI328($l8 + 8528, 0);
namespace\__storeI328($l8 + 7456, 0);
namespace\__storeI64($l8 + 9904, 0);
namespace\__storeI328($l8 + 8240, 0);
namespace\__storeI64($l8 + 9912, 0);
namespace\__storeI64($l8 + 9920, 0);
$l13 = (namespace\__loadF64($l8 + 1392));
namespace\__fill($__bloodpdfEngineM, ($l8 + 9208) & 0xFFFFFFFF, 0, 665);
namespace\__storeI32($l8 + 9944, 0);
namespace\__storeI64($l8 + 9936, 4624971637328130867);
namespace\__storeF64($l8 + 9928, $l13 * (0.75));
F293::run(($l8 + 1128) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l8 + 1784) & 0xFFFFFFFF, $l11, 280);
namespace\__fill($__bloodpdfEngineM, ($l8 + 2192) & 0xFFFFFFFF, 0, 80);
namespace\__storeI64($l8 + 2280, 4194304);
namespace\__storeI64($l8 + 2272, 32);
$t47 = namespace\__loadF64($l8 + 1768);
$t48 = namespace\__loadF64($l8 + 1776);
F507::run(($l8 + 2440) & 0xFFFFFFFF, ($l8 + 1784) & 0xFFFFFFFF, ($l8 + 7456) & 0xFFFFFFFF, ($l8 + 2192) & 0xFFFFFFFF, $t47, $t48);
$l2 = ($l0 + 2192) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1784) & 0xFFFFFFFF, $l2, 200);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 200);
$l16 = ($l8 + 5464) & 0xFFFFFFFF;
F477::run($l16);
namespace\__copy($__bloodpdfEngineM, $l16, ($l8 + 1784) & 0xFFFFFFFF, 200);
F478::run(($l8 + 1784) & 0xFFFFFFFF);
$l25 = ($l0 + 1944) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 2192) & 0xFFFFFFFF, $l25, 248);
namespace\__copy($__bloodpdfEngineM, $l25, ($l8 + 1784) & 0xFFFFFFFF, 248);
$l26 = ($l8 + 5216) & 0xFFFFFFFF;
F479::run($l26);
namespace\__copy($__bloodpdfEngineM, $l26, ($l8 + 2192) & 0xFFFFFFFF, 248);
$l3 = (namespace\__loadI64($l21));
namespace\__storeI64($l21, 0);
$l15 = (namespace\__loadI64($l21 + 8));
namespace\__storeI64($l21 + 8, 0);
$l27 = (namespace\__loadI64($l21 + 16));
namespace\__storeI64($l21 + 16, 0);
namespace\__storeI64($l8 + 2168, $l3);
namespace\__storeI64($l8 + 2176, $l15);
namespace\__storeI64($l8 + 2184, $l27);
$t52 = namespace\__loadI32($l8 + 6792);
$t53 = namespace\__loadI64($l8 + 6800);
$t54 = namespace\__loadI64($l8 + 6808);
F480::run($t52, $t53, $t54);
namespace\__storeI64($l8 + 6808, (namespace\__loadI64($l8 + 2184)));
namespace\__storeI64($l8 + 6800, (namespace\__loadI64($l8 + 2176)));
namespace\__storeI64($l8 + 6792, (namespace\__loadI64($l8 + 2168)));
namespace\__storeI64($l8 + 6736, (namespace\__loadI64($l8 + 1664)));
namespace\__storeI64($l8 + 6744, (namespace\__loadI64($l8 + 1672)));
namespace\__storeI64($l8 + 6752, (namespace\__loadI64($l8 + 1680)));
namespace\__storeI64($l8 + 6760, (namespace\__loadI64($l8 + 1688)));
namespace\__storeI64($l8 + 2144, (namespace\__loadI64($l8 + 1720)));
namespace\__storeI64($l8 + 2152, (namespace\__loadI64($l8 + 1728)));
namespace\__storeI64($l8 + 2160, (namespace\__loadI64($l8 + 1736)));
namespace\__storeI64($l8 + 1720, 0);
namespace\__storeI64($l8 + 1736, 0);
namespace\__storeI64($l8 + 1728, 0);
$t65 = namespace\__loadI32($l8 + 6816);
$t66 = namespace\__loadI64($l8 + 6824);
$t67 = namespace\__loadI64($l8 + 6832);
F510::run($t65, $t66, $t67);
namespace\__storeI328($l8 + 7440, 1);
namespace\__storeI64($l8 + 6832, (namespace\__loadI64($l8 + 2160)));
namespace\__storeI64($l8 + 6824, (namespace\__loadI64($l8 + 2152)));
namespace\__storeI64($l8 + 6816, (namespace\__loadI64($l8 + 2144)));
$l3 = (namespace\__loadI64($l8 + 1760));
namespace\__storeI64($l8 + 2136, $l3);
namespace\__storeI64($l8 + 2120, (namespace\__loadI64($l8 + 1744)));
namespace\__storeI64($l8 + 2128, (namespace\__loadI64($l8 + 1752)));
if ((($l3 > 0))) { goto B272; }
if ((($l3 !== -5764607523034234880))) { goto B271; }
B272:
namespace\f115(($l8 + 2120) & 0xFFFFFFFF);
B271:
$l10 = ($l8 + 7032) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 7048)) < 1))) { goto B281; }
namespace\f64($l10);
B281:
$l28 = ($l0 + 665) & 0xFFFFFFFF;
$l29 = ($l0 + 664) & 0xFFFFFFFF;
$l4 = ($l8 + 6816) & 0xFFFFFFFF;
$l30 = ($l8 + 1720) & 0xFFFFFFFF;
$l11 = ($l8 + 6792) & 0xFFFFFFFF;
$l31 = ($l8 + 1696) & 0xFFFFFFFF;
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l8 + 2136)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l8 + 2128)));
namespace\__storeI64($l10, (namespace\__loadI64($l8 + 2120)));
$l3 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
if ((($l3 === 0))) { goto B300; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 1784) & 0xFFFFFFFF, $l6, 96);
F385::run(($l8 + 1784) & 0xFFFFFFFF);
$l6 = ($l6 + 96) & 0xFFFFFFFF;
if (((F688::run(($l8 + 2440) & 0xFFFFFFFF, ($l8 + 1784) & 0xFFFFFFFF)) & 1)) { continue 1; }
break;
}
B300:
F508::run(($l8 + 2192) & 0xFFFFFFFF, ($l8 + 2440) & 0xFFFFFFFF, $l5, $l17, $l22, $l19, 1245920, 0, 0.0);
$t84 = namespace\__loadI64($l8 + 5600);
$l6 = (namespace\__loadI32($l8 + 2280));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t84 ^ \PHP_INT_MIN)))) { goto B151; }
$l6 = ((namespace\__loadI32($l8 + 5592)) + ((($l6 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((($l9 & 1) === 0))) { goto B324; }
$t89 = namespace\__loadF64($l6 + 8);
$t90 = namespace\__loadF64($l8 + 2208);
$l13 = (($l14 + $l22) - $t89) - $t90;
goto B323;
B324:
$t91 = namespace\__loadF64($l6 + 24);
$l13 = $l14 + $t91;
B323:
$t92 = namespace\__loadF64($l8 + 2192);
$l13 = $l13 - $t92;
if (((((int)(((\abs($l13)) > (0.001)))) === 0))) { goto B335; }
F580::run(($l8 + 2440) & 0xFFFFFFFF, ($l8 + 2192) & 0xFFFFFFFF, $l13, 0.0);
B335:
$l3 = (F143::run(($l8 + 2192) & 0xFFFFFFFF, $l11));
$l7 = (namespace\__loadI64($l8 + 6800));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B150; }
$l6 = (namespace\__loadI32($l8 + 6792));
if ((((namespace\__loadI64($l8 + 6808)) !== 0))) { goto B350; }
namespace\__store24($l8 + 1784, 0, $l7, $l6);
namespace\f144(($l8 + 1784) & 0xFFFFFFFF, $l7, $l7, 1754555121);
namespace\__storeI32($l8 + 6796, 0);
namespace\__storeI64($l8 + 6808, (namespace\__loadI64($l8 + 1800)));
namespace\__storeI64($l8 + 6800, (namespace\__loadI64($l8 + 1792)));
$l6 = (namespace\__loadI32($l8 + 1784));
namespace\__storeI32($l8 + 6792, $l6);
B350:
$l9 = namespace\__mul32((($l3 & 0xFFFFFFFF)), 696);
$l6 = ($l6 + $l9) & 0xFFFFFFFF;
namespace\__storeI32($l6 + 644, $l17);
namespace\__storeI3216($l6 + 641, 0);
namespace\__storeI328($l6 + 640, 1);
namespace\__storeI328((($l6 + 643) & 0xFFFFFFFF), 0);
namespace\__storeF64((((namespace\__loadI32($l8 + 6792)) + $l9) & 0xFFFFFFFF) + 632, $l12);
$l6 = ($l8 + 6768) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 6784)) === 0))) { goto B377; }
namespace\f80((namespace\__loadI6432U($l8 + 6768)));
B377:
namespace\__zero24($l6);
$l6 = ($l8 + 3760) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l8 + 3760)) !== 1))) { goto B388; }
F372::run($l6);
B388:
namespace\__fill($__bloodpdfEngineM, $l6, 0, 176);
$t109 = namespace\__loadI32($l8 + 4888);
$t110 = namespace\__loadI64($l8 + 4896);
$t111 = namespace\__loadI64($l8 + 4904);
F560::run($t109, $t110, $t111);
namespace\__zero24($l8 + 4888);
if ((((namespace\__loadI328U($l8 + 2440)) !== 1))) { goto B402; }
F551::run(($l8 + 2440) & 0xFFFFFFFF);
B402:
namespace\__fill($__bloodpdfEngineM, ($l8 + 2440) & 0xFFFFFFFF, 0, 472);
$l6 = ($l8 + 3512) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l8 + 3512)) !== 1))) { goto B410; }
F552::run($l6);
B410:
namespace\__fill($__bloodpdfEngineM, $l6, 0, 248);
$l6 = ($l8 + 3224) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l8 + 3224)) !== 1))) { goto B418; }
F553::run($l6);
B418:
namespace\__fill($__bloodpdfEngineM, $l6, 0, 288);
$t118 = namespace\__loadI32($l8 + 6840);
$t119 = namespace\__loadI64($l8 + 6848);
$t120 = namespace\__loadI64($l8 + 6856);
F364::run($t118, $t119, $t120);
namespace\__zero24($l8 + 6840);
$t121 = namespace\__loadI32($l8 + 6864);
$t122 = namespace\__loadI64($l8 + 6872);
$t123 = namespace\__loadI64($l8 + 6880);
namespace\f150($t121, $t122, $t123);
namespace\__zero24($l8 + 6864);
$t124 = namespace\__loadI32($l8 + 6888);
$t125 = namespace\__loadI64($l8 + 6896);
$t126 = namespace\__loadI64($l8 + 6904);
F511::run($t124, $t125, $t126);
namespace\__zero24($l8 + 6888);
$t127 = namespace\__loadI32($l8 + 6912);
$t128 = namespace\__loadI64($l8 + 6920);
$t129 = namespace\__loadI64($l8 + 6928);
F511::run($t127, $t128, $t129);
namespace\__zero24($l8 + 6912);
$l6 = ($l8 + 6936) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 6952)) === 0))) { goto B454; }
namespace\f80((namespace\__loadI6432U($l8 + 6936)));
B454:
namespace\__zero24($l6);
$l6 = ($l8 + 6960) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 6976)) === 0))) { goto B465; }
namespace\f80((namespace\__loadI6432U($l8 + 6960)));
B465:
namespace\__zero24($l6);
$t136 = namespace\__loadI32($l8 + 6984);
$t137 = namespace\__loadI64($l8 + 6992);
$t138 = namespace\__loadI64($l8 + 7000);
F512::run($t136, $t137, $t138);
namespace\__zero24($l8 + 6984);
$t139 = namespace\__loadI32($l8 + 7008);
$t140 = namespace\__loadI64($l8 + 7016);
$t141 = namespace\__loadI64($l8 + 7024);
F513::run($t139, $t140, $t141);
namespace\__zero24($l8 + 7008);
if ((((namespace\__loadI64($l8 + 7048)) < 1))) { goto B489; }
namespace\f64($l10);
B489:
namespace\__zero24($l10);
$t144 = namespace\__loadI32($l8 + 7056);
$t145 = namespace\__loadI64($l8 + 7064);
$t146 = namespace\__loadI64($l8 + 7072);
F514::run($t144, $t145, $t146);
namespace\__zero24($l8 + 7056);
$l10 = ($l8 + 7080) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 7096)) === 0))) { goto B506; }
namespace\f80((namespace\__loadI6432U($l8 + 7080)));
B506:
namespace\__zero24($l10);
$t150 = namespace\__loadI32($l8 + 7104);
$t151 = namespace\__loadI64($l8 + 7112);
$t152 = namespace\__loadI64($l8 + 7120);
namespace\f315($t150, $t151, $t152);
namespace\__zero24($l8 + 7104);
$t153 = namespace\__loadI32($l8 + 7128);
$t154 = namespace\__loadI64($l8 + 7136);
$t155 = namespace\__loadI64($l8 + 7144);
F482::run($t153, $t154, $t155);
namespace\__zero24($l8 + 7128);
$t156 = namespace\__loadI32($l8 + 7152);
$t157 = namespace\__loadI64($l8 + 7160);
$t158 = namespace\__loadI64($l8 + 7168);
F515::run($t156, $t157, $t158);
namespace\__zero24($l8 + 7152);
$l10 = ($l8 + 7176) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 7192)) === 0))) { goto B538; }
namespace\f80((namespace\__loadI6432U($l8 + 7176)));
B538:
namespace\__zero24($l10);
$t162 = namespace\__loadI32($l8 + 7200);
$t163 = namespace\__loadI64($l8 + 7208);
$t164 = namespace\__loadI64($l8 + 7216);
F433::run($t162, $t163, $t164);
namespace\__zero24($l8 + 7200);
$t165 = namespace\__loadI32($l8 + 7224);
$t166 = namespace\__loadI64($l8 + 7232);
$t167 = namespace\__loadI64($l8 + 7240);
F430::run($t165, $t166, $t167);
namespace\__zero24($l8 + 7224);
$t168 = namespace\__loadI32($l8 + 7248);
$t169 = namespace\__loadI64($l8 + 7256);
$t170 = namespace\__loadI64($l8 + 7264);
F516::run($t168, $t169, $t170);
namespace\__zero24($l8 + 7248);
$l10 = ($l8 + 4936) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1784) & 0xFFFFFFFF, $l10, 280);
namespace\__fill($__bloodpdfEngineM, $l10, 0, 280);
F382::run(($l8 + 1128) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l8 + 1128) & 0xFFFFFFFF, ($l8 + 1784) & 0xFFFFFFFF, 280);
$l3 = (namespace\__loadI64($l8 + 4864));
namespace\__storeI64($l8 + 4864, 0);
namespace\__storeI64($l8 + 2096, $l3);
$l3 = (namespace\__loadI64($l8 + 4872));
namespace\__storeI64($l8 + 4872, 0);
namespace\__storeI64($l8 + 2104, $l3);
$l3 = (namespace\__loadI64($l8 + 4880));
namespace\__storeI64($l8 + 4880, 0);
namespace\__storeI64($l8 + 2112, $l3);
if ((((namespace\__loadI64($l8 + 1712)) === 0))) { goto B586; }
namespace\f80((namespace\__loadI6432U($l8 + 1696)));
B586:
namespace\__storeI64($l31 + 16, (namespace\__loadI64($l8 + 2112)));
namespace\__storeI64($l31 + 8, (namespace\__loadI64($l8 + 2104)));
namespace\__storeI64($l31, (namespace\__loadI64($l8 + 2096)));
$l10 = ($l8 + 3936) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1784) & 0xFFFFFFFF, $l10, 128);
namespace\__fill($__bloodpdfEngineM, $l10, 0, 128);
namespace\f689($l23);
namespace\__copy($__bloodpdfEngineM, $l23, ($l8 + 1784) & 0xFFFFFFFF, 128);
$l10 = ($l8 + 4064) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1784) & 0xFFFFFFFF, $l10, 128);
namespace\__fill($__bloodpdfEngineM, $l10, 0, 128);
namespace\f689($l24);
namespace\__copy($__bloodpdfEngineM, $l24, ($l8 + 1784) & 0xFFFFFFFF, 128);
namespace\__storeI64($l30 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l30 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l30, (namespace\__loadI64($l4)));
namespace\__storeI64($l4, 0);
namespace\__storeI64($l4 + 8, 0);
namespace\__storeI64($l4 + 16, 0);
F510::run(0, 0, 0);
$l10 = ($l8 + 2912) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1784) & 0xFFFFFFFF, $l10, 312);
namespace\__fill($__bloodpdfEngineM, $l10, 0, 312);
F475::run($l20);
namespace\__copy($__bloodpdfEngineM, $l20, ($l8 + 1784) & 0xFFFFFFFF, 312);
namespace\__copy($__bloodpdfEngineM, ($l8 + 1784) & 0xFFFFFFFF, $l16, 200);
namespace\__fill($__bloodpdfEngineM, $l16, 0, 200);
F477::run($l2);
namespace\__copy($__bloodpdfEngineM, $l2, ($l8 + 1784) & 0xFFFFFFFF, 200);
namespace\__copy($__bloodpdfEngineM, ($l8 + 1784) & 0xFFFFFFFF, $l26, 248);
namespace\__fill($__bloodpdfEngineM, $l26, 0, 248);
F479::run($l25);
namespace\__copy($__bloodpdfEngineM, $l25, ($l8 + 1784) & 0xFFFFFFFF, 248);
$l3 = (namespace\__loadI64($l11));
namespace\__storeI64($l11, 0);
$l7 = (namespace\__loadI64($l11 + 8));
namespace\__storeI64($l11 + 8, 0);
$l15 = (namespace\__loadI64($l11 + 16));
namespace\__storeI64($l11 + 16, 0);
namespace\__storeI64($l8 + 1784, $l3);
namespace\__storeI64($l8 + 1792, $l7);
namespace\__storeI64($l8 + 1800, $l15);
$t186 = namespace\__loadI32($l21);
$t187 = namespace\__loadI64($l21 + 8);
$t188 = namespace\__loadI64($l21 + 16);
F480::run($t186, $t187, $t188);
namespace\__storeI64($l21 + 16, (namespace\__loadI64($l8 + 1800)));
namespace\__storeI64($l21 + 8, (namespace\__loadI64($l8 + 1792)));
namespace\__storeI64($l21, (namespace\__loadI64($l8 + 1784)));
namespace\__copy($__bloodpdfEngineM, ($l8 + 1016) & 0xFFFFFFFF, ($l8 + 2192) & 0xFFFFFFFF, 112);
F523::run(($l8 + 2440) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ((($l8 + 241) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, ($l8 + 1128) & 0xFFFFFFFF, 656);
if ((((namespace\__loadI328U($l29)) === 1))) { goto B148; }
goto B147;
B152:
namespace\__storeI328($l1, 0);
namespace\__copy($__bloodpdfEngineM, ($l8 + 904) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 112);
F690::run(($l8 + 904) & 0xFFFFFFFF, $l18, $l20, $l21, 0);
$l3 = (F143::run(($l8 + 904) & 0xFFFFFFFF, $l21));
$l7 = (namespace\__loadI64($l0 + 2848));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B149; }
$l11 = (namespace\__loadI32($l0 + 2840));
if ((((namespace\__loadI64($l0 + 2856)) !== 0))) { goto B673; }
namespace\__store24($l8 + 2440, 0, $l7, $l11);
namespace\f144(($l8 + 2440) & 0xFFFFFFFF, $l7, $l7, 3960553785);
$l11 = (namespace\__loadI32($l8 + 2440));
$l7 = (namespace\__loadI64($l8 + 2448));
namespace\__store24($l0 + 2840, (namespace\__loadI64($l8 + 2456)), $l7, $l11);
B673:
namespace\__storeF64((($l11 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 632, $l12);
namespace\__copy($__bloodpdfEngineM, ($l8 + 10) & 0xFFFFFFFF, ($l8 + 904) & 0xFFFFFFFF, 112);
$l0 = ($l8 + 3) & 0xFFFFFFFF;
goto B146;
B151:
namespace\f48(877277560, 97);
namespace\__trap();
B150:
namespace\f48(877277560, 147);
namespace\__trap();
B149:
namespace\f48(1980276892, 245);
namespace\__trap();
B148:
F429::run($l29);
B147:
namespace\__storeI328($l0 + 664, 1);
namespace\__copy($__bloodpdfEngineM, $l28, ($l8 + 241) & 0xFFFFFFFF, 663);
F431::run($l0, ($l8 + 1016) & 0xFFFFFFFF, $l5, 0);
namespace\__copy($__bloodpdfEngineM, ((($l8 + 122) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, ($l8 + 1016) & 0xFFFFFFFF, 112);
$l0 = ($l8 + 122) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B146; }
F634::run($l1);
B146:
$l10 = 1;
namespace\__storeI328($l1, 1);
namespace\__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, $l0, 119);
B27:
$__bloodpdfEngineG0 = ($l8 + 9952) & 0xFFFFFFFF;
return $l10;
}
}
