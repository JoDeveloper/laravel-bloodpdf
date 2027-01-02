<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F160 {
public static function run($l0, $l1) {
$l2 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = 0;
$l3 = (namespace\__loadI32($l0 + 324));
$t1 = namespace\__loadI32($l1 + 324);
if ((($l3 !== $t1))) { goto B6; }
$t3 = namespace\__loadI32($l0 + 312);
$t4 = namespace\__loadI32($l1 + 312);
if ((($t3 !== $t4))) { goto B6; }
if ((($l3 < 14))) { goto B16; }
$t7 = namespace\__loadI32($l0 + 316);
$t8 = namespace\__loadI32($l1 + 316);
if ((($t7 !== $t8))) { goto B6; }
B16:
$t10 = namespace\__loadI32($l0 + 320);
$t11 = namespace\__loadI32($l1 + 320);
if ((($t10 !== $t11))) { goto B6; }
$t13 = namespace\__loadI32($l0 + 328);
$t14 = namespace\__loadI32($l1 + 328);
if ((($t13 !== $t14))) { goto B6; }
$t16 = namespace\__loadI32($l0 + 332);
$t17 = namespace\__loadI32($l1 + 332);
if ((($t16 !== $t17))) { goto B6; }
$t19 = namespace\__loadI32($l0 + 336);
$t20 = namespace\__loadI32($l1 + 336);
if ((($t19 !== $t20))) { goto B6; }
$t22 = namespace\__loadI328U($l0 + 344);
$t23 = namespace\__loadI328U($l1 + 344);
if ((($t22 !== $t23))) { goto B6; }
$t25 = namespace\__loadF64($l0 + 232);
$t26 = namespace\__loadF64($l1 + 232);
if ((($t25 != $t26))) { goto B6; }
$t28 = namespace\__loadF64($l0 + 296);
$t29 = namespace\__loadF64($l1 + 296);
if ((($t28 != $t29))) { goto B6; }
$t31 = namespace\__loadF64($l0 + 304);
$t32 = namespace\__loadF64($l1 + 304);
if ((($t31 != $t32))) { goto B6; }
$t34 = namespace\__loadI3216U($l0 + 120);
$t35 = namespace\__loadI3216U($l1 + 120);
if ((($t34 !== $t35))) { goto B6; }
$t37 = namespace\__loadI328U($l0 + 128);
$t38 = namespace\__loadI328U($l1 + 128);
if ((($t37 !== $t38))) { goto B6; }
$t40 = namespace\__loadF64($l0 + 96);
$t41 = namespace\__loadF64($l1 + 96);
if ((($t40 != $t41))) { goto B6; }
if (((((F101::run(($l0 + 124) & 0xFFFFFFFF, ($l1 + 124) & 0xFFFFFFFF)) & 1) === 0))) { goto B6; }
$t45 = namespace\__loadI328U($l0 + 129);
$t46 = namespace\__loadI328U($l1 + 129);
if ((($t45 !== $t46))) { goto B6; }
$t48 = namespace\__loadI328U($l0 + 130);
$t49 = namespace\__loadI328U($l1 + 130);
if ((($t48 !== $t49))) { goto B6; }
$t51 = namespace\__loadF64($l0 + 104);
$t52 = namespace\__loadF64($l1 + 104);
if ((($t51 != $t52))) { goto B6; }
$t54 = namespace\__loadF64($l0 + 112);
$t55 = namespace\__loadF64($l1 + 112);
if ((($t54 != $t55))) { goto B6; }
$t57 = namespace\__loadI328U($l0 + 134);
$t58 = namespace\__loadI328U($l1 + 134);
if ((($t57 !== $t58))) { goto B6; }
$t60 = namespace\__loadI3216U($l0 + 122);
$t61 = namespace\__loadI3216U($l1 + 122);
if ((($t60 !== $t61))) { goto B6; }
$t63 = namespace\__loadI328U($l0 + 132);
$t64 = namespace\__loadI328U($l1 + 132);
if ((($t63 !== $t64))) { goto B6; }
if (((((F161::run(($l0 + 72) & 0xFFFFFFFF, ($l1 + 72) & 0xFFFFFFFF)) & 1) === 0))) { goto B6; }
$l4 = (namespace\__loadI64($l0 + 160));
$t69 = namespace\__loadI64($l0 + 152);
$l3 = (int)(($l4 < -6917529027641081856));
$l5 = ($l3) ? (((($l4 >> 56) & 255)) & 31) : $t69;
$l4 = (namespace\__loadI64($l1 + 160));
$t71 = namespace\__loadI64($l1 + 152);
$l6 = (int)(($l4 < -6917529027641081856));
if ((($l5 !== (($l6) ? (((($l4 >> 56) & 255)) & 31) : $t71)))) { goto B6; }
if ((($l5 === 0))) { goto B113; }
$t74 = namespace\__loadI32($l0 + 144);
$t75 = namespace\__loadI32($l1 + 144);
if (((namespace\f21(($l3) ? (($l0 + 144) & 0xFFFFFFFF) : $t74, ($l6) ? (($l1 + 144) & 0xFFFFFFFF) : $t75, ($l5 & 0xFFFFFFFF))))) { goto B6; }
B113:
$l2 = 1;
B6:
return $l2;
}
}
