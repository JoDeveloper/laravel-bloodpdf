<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1756 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l10 = 1;
if ((((namespace\__loadI328U($l0 + 1488)) !== 1))) { goto B9; }
$t2 = namespace\__loadI328U((($l0 + 3061) & 0xFFFFFFFF));
$t3 = namespace\__loadF64($l0 + 1472);
$t4 = namespace\__loadF64($l8 + 8);
$t5 = namespace\__loadF64($l8 + 24);
$t6 = namespace\__loadF64($l9 + 8);
$t7 = namespace\__loadF64($l9 + 24);
$l5 = (F563::run($t2, $t3, $t4, $t5, $t6, $t7));
goto B8;
B9:
$l10 = (int)((($l4 & 255) === 1));
B8:
$l11 = 1;
if ((((namespace\__loadI328U($l0 + 1512)) !== 1))) { goto B27; }
$t11 = namespace\__loadI328U((($l0 + 3061) & 0xFFFFFFFF));
$t12 = namespace\__loadF64($l0 + 1496);
$t13 = namespace\__loadF64($l8);
$t14 = namespace\__loadF64($l8 + 16);
$t15 = namespace\__loadF64($l9);
$t16 = namespace\__loadF64($l9 + 16);
$l7 = (F1254::run($t11, $t12, $t13, $t14, $t15, $t16));
goto B26;
B27:
$l11 = (int)(($l6 !== 0));
B26:
$l12 = 0.0;
if ((((namespace\__loadI328U($l0 + 1536)) !== 1))) { goto B44; }
$t20 = namespace\__loadI328U((($l0 + 3061) & 0xFFFFFFFF));
$t21 = namespace\__loadF64($l0 + 1520);
$t22 = namespace\__loadF64($l8 + 8);
$t23 = namespace\__loadF64($l8 + 24);
$t24 = namespace\__loadF64($l9 + 8);
$t25 = namespace\__loadF64($l9 + 24);
$l12 = (F563::run($t20, $t21, $t22, $t23, $t24, $t25));
B44:
$l13 = 1000000000.0;
if ((((namespace\__loadI328U($l0 + 1560)) !== 1))) { goto B58; }
$l13 = $l12;
$t29 = namespace\__loadI328U((($l0 + 3061) & 0xFFFFFFFF));
$t30 = namespace\__loadF64($l0 + 1544);
$t31 = namespace\__loadF64($l8 + 8);
$t32 = namespace\__loadF64($l8 + 24);
$t33 = namespace\__loadF64($l9 + 8);
$t34 = namespace\__loadF64($l9 + 24);
$l14 = (F563::run($t29, $t30, $t31, $t32, $t33, $t34));
if ((($l12 > $l14))) { goto B58; }
$l13 = $l12;
if ((($l14 != $l14))) { goto B58; }
if ((($l12 == $l14))) { goto B76; }
$l13 = $l14;
goto B58;
B76:
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
B58:
$l14 = 0.0;
if ((((namespace\__loadI328U($l0 + 1584)) !== 1))) { goto B85; }
$t41 = namespace\__loadI328U((($l0 + 3061) & 0xFFFFFFFF));
$t42 = namespace\__loadF64($l0 + 1568);
$t43 = namespace\__loadF64($l8);
$t44 = namespace\__loadF64($l8 + 16);
$t45 = namespace\__loadF64($l9);
$t46 = namespace\__loadF64($l9 + 16);
$l14 = (F1254::run($t41, $t42, $t43, $t44, $t45, $t46));
B85:
$l15 = 1000000000.0;
if ((((namespace\__loadI328U($l0 + 1608)) !== 1))) { goto B99; }
$l15 = $l14;
$t50 = namespace\__loadI328U((($l0 + 3061) & 0xFFFFFFFF));
$t51 = namespace\__loadF64($l0 + 1592);
$t52 = namespace\__loadF64($l8);
$t53 = namespace\__loadF64($l8 + 16);
$t54 = namespace\__loadF64($l9);
$t55 = namespace\__loadF64($l9 + 16);
$l16 = (F1254::run($t50, $t51, $t52, $t53, $t54, $t55));
if ((($l14 > $l16))) { goto B99; }
$l15 = $l14;
if ((($l16 != $l16))) { goto B99; }
if ((($l14 == $l16))) { goto B117; }
$l15 = $l16;
goto B99;
B117:
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
B99:
if ((($l10 === 0))) { goto B126; }
$l5 = (namespace\f290($l5, $l12, $l13));
goto B125;
B126:
if ((($l11 === 0))) { goto B133; }
$t63 = namespace\f290($l7, $l14, $l15);
$l5 = (namespace\f290((($l3 > (0.001))) ? ($l3 * $t63) : $l1, $l12, $l13));
goto B125;
B133:
if (((((int)(($l3 > (0.001)))) === 0))) { goto B143; }
$l0 = (int)(($l1 > $l13));
if ((($l0 === 0))) { goto B149; }
if ((($l2 > $l15))) { goto B148; }
B149:
$l9 = (int)(($l1 < $l12));
if ((($l9 === 0))) { goto B156; }
if ((($l2 < $l14))) { goto B147; }
B156:
if ((($l0 === 0))) { goto B146; }
if (((((int)(($l2 < $l14))) === 0))) { goto B146; }
goto B141;
B148:
$l7 = 0.001;
$l14 = 0.001;
if ((($l1 < (0.001)))) { goto B171; }
$l14 = 0.001;
if ((($l1 != $l1))) { goto B171; }
$l14 = $l1;
if ((($l1 != (0.001)))) { goto B171; }
$l14 = 0.001;
B171:
$l14 = namespace\__fdiv($l13, $l14);
if ((($l2 < (0.001)))) { goto B183; }
if ((($l2 != $l2))) { goto B183; }
$l7 = $l2;
if ((($l2 != (0.001)))) { goto B183; }
$l7 = 0.001;
B183:
$l5 = $l13;
if ((($l14 <= (namespace\__fdiv($l15, $l7))))) { goto B125; }
$l5 = $l3 * $l15;
if ((($l12 > $l5))) { goto B142; }
if ((($l5 != $l5))) { goto B142; }
if ((($l12 != $l5))) { goto B125; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
goto B125;
B147:
$l15 = 0.001;
$l5 = 0.001;
if ((($l1 < (0.001)))) { goto B208; }
$l5 = 0.001;
if ((($l1 != $l1))) { goto B208; }
$l5 = $l1;
if ((($l1 != (0.001)))) { goto B208; }
$l5 = 0.001;
B208:
$l1 = namespace\__fdiv($l12, $l5);
if ((($l2 < (0.001)))) { goto B220; }
if ((($l2 != $l2))) { goto B220; }
$l15 = $l2;
if ((($l2 != (0.001)))) { goto B220; }
$l15 = 0.001;
B220:
$l5 = $l12;
if (((((int)(($l1 <= (namespace\__fdiv($l14, $l15))))) === 0))) { goto B125; }
$l5 = $l3 * $l14;
if ((($l13 < $l5))) { goto B141; }
if ((($l5 != $l5))) { goto B141; }
if ((($l13 != $l5))) { goto B125; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
goto B125;
B146:
$l5 = ($l0) ? $l13 : $l12;
$l8 = (int)(($l2 > $l15));
$l5 = ($l9) ? (($l8) ? $l12 : $l5) : $l5;
if (($l9)) { goto B125; }
if (($l0)) { goto B125; }
if ((($l8 === 0))) { goto B250; }
$l5 = $l3 * $l15;
if ((($l12 > $l5))) { goto B142; }
if ((($l5 != $l5))) { goto B142; }
if ((($l12 != $l5))) { goto B125; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
goto B125;
B250:
$l5 = $l1;
if (((((int)(($l2 < $l14))) === 0))) { goto B125; }
$l5 = $l3 * $l14;
if ((($l13 < $l5))) { goto B141; }
if ((($l5 != $l5))) { goto B141; }
if ((($l13 != $l5))) { goto B125; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
goto B125;
B143:
$l5 = (namespace\f290($l1, $l12, $l13));
goto B125;
B142:
$l5 = $l12;
goto B125;
B141:
$l5 = $l13;
B125:
$l12 = 0.0;
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B286; }
$l12 = $l5;
if ((($l5 != (0.0)))) { goto B286; }
$l12 = 0.0;
B286:
return $l12;
}
}
