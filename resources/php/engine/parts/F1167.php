<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1167 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1168::run(($l3 + 168) & 0xFFFFFFFF, $l1, $l2);
$l4 = 0;
if ((((namespace\__loadI328U($l3 + 168)) !== 1))) { goto B21; }
$l5 = (namespace\__loadF64($l3 + 184));
$l6 = (namespace\__loadF64($l3 + 176));
$l7 = ($l1 + 1472) & 0xFFFFFFFF;
F482::run(($l3 + 64) & 0xFFFFFFFF, $l7, $l2);
$l8 = 0.0;
$l2 = 0;
$l9 = (namespace\__loadI64($l3 + 64));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l9 & 255) !== 1))) { goto B35; }
if ((($l2 > 63))) { goto B35; }
$l9 = (($l9 >> 32) & 4294967295);
$t7 = namespace\__loadI64($l1 + 1624);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B43; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t9 = namespace\__loadI32($l1 + 1616);
$l4 = ($l9 & 0xFFFFFFFF);
if ((((namespace\__loadI328U((((($t9 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) === 1))) { goto B49; }
F482::run(($l3 + 48) & 0xFFFFFFFF, $l7, $l4);
$l9 = (namespace\__loadI64($l3 + 48));
continue 1;
B49:
F873::run(($l3 + 24) & 0xFFFFFFFF, $l7, $l4);
$l10 = (namespace\__loadI64($l3 + 40));
namespace\__storeI64($l3 + 160, $l10);
$l11 = (namespace\__loadI64($l3 + 32));
namespace\__storeI64($l3 + 152, $l11);
namespace\__storeI32($l3 + 148, (namespace\__loadI32($l3 + 28)));
$l12 = (namespace\__loadI32($l3 + 24));
namespace\__storeI32($l3 + 144, $l12);
$l13 = (int)(($l10 < -6917529027641081856));
$l14 = (int)(((($l13) ? (((($l10 >> 56) & 255)) & 31) : $l11) !== 4));
if (($l14)) { goto B72; }
if ((((namespace\__loadI32((($l13) ? (($l3 + 144) & 0xFFFFFFFF) : $l12))) !== 1819112552))) { goto B72; }
if ((($l10 < 1))) { goto B35; }
namespace\f64(($l3 + 144) & 0xFFFFFFFF);
goto B35;
B72:
$l15 = 0;
$t21 = namespace\__loadI64($l1 + 1424);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN)))) { goto B86; }
$l15 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B86:
$t25 = namespace\__loadI64($l1 + 264);
if ((!(($l15 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN)))) { goto B36; }
$l15 = ((namespace\__loadI32($l1 + 256)) + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l15 + 1464) & 0xFFFFFFFF))) === 0))) { goto B97; }
$l4 = 0;
if ((($l10 < 1))) { goto B21; }
namespace\f64(($l3 + 144) & 0xFFFFFFFF);
goto B21;
B97:
F143::run(($l3 + 112) & 0xFFFFFFFF, $l15);
F142::run(($l3 + 80) & 0xFFFFFFFF, $l15, $l6);
$l16 = 0.0;
$l17 = 0.0;
if ((((namespace\__loadI328U((($l15 + 1680) & 0xFFFFFFFF))) === 0))) { goto B113; }
$l17 = (namespace\f252(($l15 + 1664) & 0xFFFFFFFF, $l6));
B113:
if ((((namespace\__loadI328U((($l15 + 1632) & 0xFFFFFFFF))) === 0))) { goto B120; }
$l16 = (namespace\f252(($l15 + 1616) & 0xFFFFFFFF, $l6));
B120:
$t37 = namespace\__loadF64($l3 + 136);
$t38 = namespace\__loadF64($l3 + 120);
$t39 = namespace\__loadF64($l3 + 104);
$t40 = namespace\__loadF64($l3 + 88);
$l8 = ((($l8 + $t37) + $t38) + $t39) + $t40;
$l15 = 0;
if (($l14)) { goto B133; }
$l15 = (int)(((namespace\__loadI32((($l13) ? (($l3 + 144) & 0xFFFFFFFF) : $l12))) === 2036625250));
B133:
$l8 = $l17 + $l8;
if ((($l10 < 1))) { goto B140; }
namespace\f64(($l3 + 144) & 0xFFFFFFFF);
B140:
$l8 = $l16 + $l8;
if (($l15)) { goto B35; }
F482::run(($l3 + 8) & 0xFFFFFFFF, $l7, $l4);
$l9 = (namespace\__loadI64($l3 + 8));
continue 1;
B43:
break;
}
namespace\f48(2046134473, 32);
namespace\__trap();
B36:
namespace\f48(2046134473, 68);
namespace\__trap();
B35:
$l16 = 1.0;
$l6 = $l6 - $l8;
if ((($l6 < (1.0)))) { goto B162; }
if ((($l6 != $l6))) { goto B162; }
$l16 = $l6;
if ((($l6 != (1.0)))) { goto B162; }
$l16 = 1.0;
B162:
namespace\__storeF64($l0 + 16, $l5);
namespace\__storeF64($l0 + 8, $l16);
$l4 = 1;
B21:
namespace\__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 192) & 0xFFFFFFFF;
}
}
