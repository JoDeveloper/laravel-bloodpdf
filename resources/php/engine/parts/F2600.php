<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2600 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__zero24($l2 + 56);
$t0 = namespace\__loadI6432S($l1 + 52);
F2048::run(($l2 + 56) & 0xFFFFFFFF, $t0);
namespace\f94(($l2 + 56) & 0xFFFFFFFF, 1094830, 3);
$t1 = namespace\__loadI6432S($l1 + 56);
$t2 = namespace\__loadI6432S($l1 + 60);
$t3 = namespace\__loadI6432S($l1 + 64);
$t4 = namespace\__loadI6432S($l1 + 68);
F2047::run(($l2 + 56) & 0xFFFFFFFF, $t1, $t2, $t3, $t4);
namespace\f94(($l2 + 56) & 0xFFFFFFFF, 1097989, 4);
$l3 = (namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF)));
if ((($l3 === 0))) { goto B40; }
$l4 = (namespace\__loadI32($l1));
namespace\__storeI64($l2 + 152, 0);
namespace\__storeI64($l2 + 160, 0);
namespace\__storeI64($l2 + 168, 0);
namespace\__storeI64($l2 + 128, 0);
namespace\__storeI64($l2 + 136, 0);
namespace\__storeI64($l2 + 144, 0);
$l5 = 0.0;
$l6 = 0;
$l7 = $l3;
$l1 = $l4;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B69; }
$t10 = (namespace\__loadI328U($l1));
if ($t10 === 0) { goto B74; } elseif ($t10 === 1) { goto B73; } elseif ($t10 === 2) { goto B72; } elseif ($t10 === 3) { goto B75; } else { goto B74; }
B75:
if (((($l6 & 1) === 0))) { goto B80; }
F2607::run(($l2 + 128) & 0xFFFFFFFF, $l8, $l5, $l10, $l9);
B80:
$l6 = 0;
if ((((namespace\__loadI64($l2 + 136)) === 0))) { goto B62; }
$l11 = (namespace\f69(($l2 + 152) & 0xFFFFFFFF, 24, 1028080867));
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l2 + 144)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l2 + 136)));
namespace\__storeI64($l11, (namespace\__loadI64($l2 + 128)));
namespace\__storeI64($l2 + 128, 0);
namespace\__storeI64($l2 + 136, 0);
namespace\__storeI64($l2 + 144, 0);
goto B62;
B74:
$l5 = (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF)));
$l8 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
$l6 = 1;
if (((((int)(((namespace\__loadI64($l2 + 136)) === 0))) === 0))) { goto B64; }
goto B63;
B73:
$l12 = (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF)));
$l13 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
if (($l6 & 1)) { goto B66; }
$l6 = 0;
goto B65;
B72:
$l12 = (namespace\__loadF64((($l1 + 48) & 0xFFFFFFFF)));
$l13 = (namespace\__loadF64((($l1 + 40) & 0xFFFFFFFF)));
if (($l6 & 1)) { goto B68; }
$l6 = 0;
goto B67;
B69:
if ((((namespace\__loadI64($l2 + 136)) === 0))) { goto B131; }
$l1 = (namespace\f69(($l2 + 152) & 0xFFFFFFFF, 24, 1028080867));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l2 + 144)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l2 + 136)));
namespace\__storeI64($l1, (namespace\__loadI64($l2 + 128)));
goto B130;
B131:
if ((((namespace\__loadI64($l2 + 144)) === 0))) { goto B130; }
namespace\f80((namespace\__loadI6432U($l2 + 128)));
B130:
$l14 = 0;
$l1 = 0;
$l7 = 0;
$l15 = (namespace\__loadI64($l2 + 160));
if ((($l15 === 0))) { goto B154; }
namespace\f73(($l2 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l15, 0, 1028080867);
$l1 = (namespace\__loadI32($l2 + 32));
$l7 = (namespace\__loadI64($l2 + 48));
B154:
namespace\__store24($l2 + 104, $l7, 0, $l1);
$l8 = 0.0;
$l16 = (namespace\__loadI32($l2 + 152));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l15))) { goto B172; }
$l11 = ($l16 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l11 + 8));
$l5 = 0.0;
$l6 = 56;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B182; }
$l1 = ((namespace\__loadI32($l11)) + $l6) & 0xFFFFFFFF;
$t46 = namespace\__loadF64((($l1 + 4294967240) & 0xFFFFFFFF));
$t47 = namespace\__loadF64($l1);
$t48 = namespace\__loadF64((($l1 + 4294967248) & 0xFFFFFFFF));
$t49 = namespace\__loadF64((($l1 + 4294967288) & 0xFFFFFFFF));
$l5 = $l5 + (($t46 * $t47) - ($t48 * $t49));
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l6 = ($l6 + 72) & 0xFFFFFFFF;
continue 1;
}
B182:
namespace\__storeF64((namespace\f69(($l2 + 104) & 0xFFFFFFFF, 8, 1028080867)), $l5);
$l8 = $l8 + $l5;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B172:
$l17 = (int)(($l8 <= (0.0)));
$l18 = ($l17) ? (1.0) : (-1.0);
$l19 = (namespace\__loadI32($l2 + 104));
$l20 = (namespace\__loadI64($l2 + 112));
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l15))) { goto B221; }
if ((($l14 !== $l20))) { goto B220; }
namespace\f48(514040433, 186);
namespace\__trap();
B221:
if ((((namespace\__loadI64($l2 + 120)) === 0))) { goto B229; }
namespace\f80($l19);
B229:
$t57 = namespace\__loadI64($l2 + 168);
F2608::run($l16, $l15, $t57);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B219; }
$t60 = (namespace\__loadI328U($l4));
if ($t60 === 0) { goto B245; } elseif ($t60 === 1) { goto B244; } elseif ($t60 === 2) { goto B243; } elseif ($t60 === 3) { goto B242; } else { goto B245; }
B245:
$t61 = namespace\__loadF64((($l4 + 8) & 0xFFFFFFFF));
$t62 = namespace\__loadF64((($l4 + 16) & 0xFFFFFFFF));
F411::run(($l2 + 56) & 0xFFFFFFFF, $t61, $t62, 1245296);
goto B241;
B244:
$t63 = namespace\__loadF64((($l4 + 8) & 0xFFFFFFFF));
$t64 = namespace\__loadF64((($l4 + 16) & 0xFFFFFFFF));
F411::run(($l2 + 56) & 0xFFFFFFFF, $t63, $t64, 1245128);
goto B241;
B243:
$l5 = (namespace\__loadF64((($l4 + 48) & 0xFFFFFFFF)));
$l8 = (namespace\__loadF64((($l4 + 40) & 0xFFFFFFFF)));
$l13 = (namespace\__loadF64((($l4 + 32) & 0xFFFFFFFF)));
$l12 = (namespace\__loadF64((($l4 + 24) & 0xFFFFFFFF)));
$t69 = namespace\__loadF64((($l4 + 8) & 0xFFFFFFFF));
$t70 = namespace\__loadF64((($l4 + 16) & 0xFFFFFFFF));
F411::run(($l2 + 56) & 0xFFFFFFFF, $t69, $t70, 1245176);
F411::run(($l2 + 56) & 0xFFFFFFFF, $l12, $l13, 1245176);
F411::run(($l2 + 56) & 0xFFFFFFFF, $l8, $l5, 1245224);
goto B241;
B242:
namespace\f94(($l2 + 56) & 0xFFFFFFFF, 1095093, 2);
B241:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l4 = ($l4 + 56) & 0xFFFFFFFF;
continue 1;
}
B220:
$l1 = ($l14 & 0xFFFFFFFF);
$l5 = (namespace\__loadF64((($l19 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l17 === 0))) { goto B286; }
$l21 = (int)(($l5 <= (0.0)));
goto B285;
B286:
$l21 = 0;
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B285; }
$l21 = 1;
B285:
$l11 = ($l16 + ((($l1 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l22 = (namespace\__loadI64($l11 + 8));
if (((((int)(($l22 === 0))) === 0))) { goto B298; }
$l7 = 0;
$l1 = 0;
goto B297;
B298:
namespace\f73(($l2 + 8) & 0xFFFFFFFF, 0, 0, 0, 72, $l22, 0, 1028080867);
$l1 = (namespace\__loadI32($l2 + 8));
$l7 = (namespace\__loadI64($l2 + 24));
B297:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
namespace\__store24($l2 + 80, $l7, 0, $l1);
$l7 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l6 = ((namespace\__mul32((($l22 & 0xFFFFFFFF)), 72)) + 4294967224) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === -1))) { goto B321; }
$t79 = namespace\__loadI64($l11 + 8);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t79 ^ \PHP_INT_MIN)))) { goto B218; }
$l1 = ((namespace\__loadI32($l11)) + $l6) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l1 + 64) & 0xFFFFFFFF))) === 1))) { goto B330; }
$l5 = 0.0;
$l23 = 0;
$l8 = 0.0;
$l13 = 0.0;
$l12 = 0.0;
goto B329;
B330:
$l12 = (namespace\__loadF64((($l1 + 24) & 0xFFFFFFFF)));
$l13 = (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF)));
$l8 = (namespace\__loadF64((($l1 + 40) & 0xFFFFFFFF)));
$l5 = (namespace\__loadF64((($l1 + 32) & 0xFFFFFFFF)));
$l23 = 1;
B329:
$l9 = (namespace\__loadF64((($l1 + 48) & 0xFFFFFFFF)));
$l10 = (namespace\__loadF64((($l1 + 56) & 0xFFFFFFFF)));
$l24 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
$l25 = (namespace\__loadF64($l1));
$l1 = (namespace\f69(($l2 + 80) & 0xFFFFFFFF, 72, 1028080867));
namespace\__storeI328($l1 + 64, $l23);
namespace\__storeF64($l1 + 56, $l24);
namespace\__storeF64($l1 + 48, $l25);
namespace\__storeF64($l1 + 40, $l12);
namespace\__storeF64($l1 + 32, $l13);
namespace\__storeF64($l1 + 24, $l8);
namespace\__storeF64($l1 + 16, $l5);
namespace\__storeF64($l1 + 8, $l10);
namespace\__storeF64($l1, $l9);
$l6 = ($l6 + 4294967224) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
continue 1;
}
B321:
if (($l21)) { goto B217; }
$l1 = (namespace\__loadI32($l2 + 80));
$l7 = (namespace\__loadI64($l2 + 88));
F2609::run(($l2 + 56) & 0xFFFFFFFF, (($l7 === 0)) ? 1299584 : $l1, $l7, $l18);
if (((((int)(((namespace\__loadI64($l2 + 96)) === 0))) === 0))) { goto B216; }
goto B215;
B219:
namespace\f94(($l2 + 56) & 0xFFFFFFFF, 1095146, 2);
goto B40;
B218:
namespace\f48(514040433, 226);
namespace\__trap();
B217:
$t98 = namespace\__loadI32($l11);
$l7 = (namespace\__loadI64($l11 + 8));
F2609::run(($l2 + 56) & 0xFFFFFFFF, (($l7 === 0)) ? 1299584 : $t98, $l7, $l18);
$l1 = (namespace\__loadI32($l2 + 80));
$l7 = (namespace\__loadI64($l2 + 88));
F2609::run(($l2 + 56) & 0xFFFFFFFF, (($l7 === 0)) ? 1299584 : $l1, $l7, $l18);
if ((((namespace\__loadI64($l2 + 96)) === 0))) { continue 1; }
namespace\f80($l1);
continue 1;
B216:
namespace\f80($l1);
B215:
$t104 = namespace\__loadI32($l11);
$l7 = (namespace\__loadI64($l11 + 8));
F2609::run(($l2 + 56) & 0xFFFFFFFF, (($l7 === 0)) ? 1299584 : $t104, $l7, $l18);
continue 1;
}
B68:
$l11 = (namespace\f249(($l2 + 128) & 0xFFFFFFFF, 72, 1028080867));
namespace\__storeF64($l11 + 8, $l5);
namespace\__storeF64($l11, $l8);
$l6 = 1;
namespace\__storeI328($l11 + 64, 1);
namespace\__storeF64($l11 + 56, $l12);
namespace\__storeF64($l11 + 48, $l13);
namespace\__storeF64($l11 + 40, (namespace\__loadF64((($l1 + 32) & 0xFFFFFFFF))));
namespace\__storeF64($l11 + 32, (namespace\__loadF64((($l1 + 24) & 0xFFFFFFFF))));
namespace\__storeF64($l11 + 24, (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF))));
namespace\__storeF64($l11 + 16, (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF))));
$t111 = namespace\__loadI64($l2 + 136);
namespace\__storeI64($l2 + 136, (\is_int($v64 = $t111 + 1) ? $v64 : namespace\__add64($t111, 1)));
B67:
$l5 = $l12;
$l8 = $l13;
goto B62;
B66:
F2607::run(($l2 + 128) & 0xFFFFFFFF, $l8, $l5, $l13, $l12);
$l6 = 1;
B65:
$l5 = $l12;
$l8 = $l13;
goto B62;
B64:
$l11 = (namespace\f69(($l2 + 152) & 0xFFFFFFFF, 24, 1028080867));
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l2 + 144)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l2 + 136)));
namespace\__storeI64($l11, (namespace\__loadI64($l2 + 128)));
namespace\__storeI64($l2 + 128, 0);
namespace\__storeI64($l2 + 136, 0);
namespace\__storeI64($l2 + 144, 0);
B63:
$l9 = $l5;
$l10 = $l8;
B62:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
B40:
$l6 = (namespace\__loadI32($l2 + 56));
$l7 = (namespace\__loadI64($l2 + 64));
$l1 = (F409::run($l0, 1098293, 0, (($l7 === 0)) ? 1299584 : $l6, $l7, 1));
if ((((namespace\__loadI64($l2 + 72)) === 0))) { goto B475; }
namespace\f80($l6);
B475:
$__bloodpdfEngineG0 = ($l2 + 176) & 0xFFFFFFFF;
return $l1;
}
}
