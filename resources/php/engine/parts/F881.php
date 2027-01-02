<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F881 {
public static function run($l0, $l1) {
$l2 = (namespace\__loadI328U($l1));
$t2 = (namespace\__loadI328U($l0));
if ($t2 === 0) { goto B14; } elseif ($t2 === 1) { goto B13; } elseif ($t2 === 2) { goto B12; } elseif ($t2 === 3) { goto B11; } elseif ($t2 === 4) { goto B10; } elseif ($t2 === 5) { goto B9; } elseif ($t2 === 6) { goto B8; } elseif ($t2 === 7) { goto B7; } elseif ($t2 === 8) { goto B6; } elseif ($t2 === 9) { goto B5; } else { goto B14; }
B14:
if (((($l2 & 255) === 0))) { goto B3; }
goto B4;
B13:
if (((($l2 & 255) !== 1))) { goto B4; }
$t5 = namespace\__loadF64($l0 + 8);
$t6 = namespace\__loadF64($l1 + 8);
$t7 = namespace\__loadF64($l0 + 16);
$t8 = namespace\__loadF64($l1 + 16);
$s0 = ((int)(($t5 == $t6))) & ((int)(($t7 == $t8)));
return $s0;
B12:
$t9 = namespace\__loadF64($l0 + 8);
$t10 = namespace\__loadF64($l1 + 8);
$s0 = ((int)((($l2 & 255) === 2))) & ((int)(($t9 == $t10)));
return $s0;
B11:
if (((($l2 & 255) !== 3))) { goto B4; }
$t12 = namespace\__loadF64($l0 + 8);
$t13 = namespace\__loadF64($l1 + 8);
$t14 = namespace\__loadF64($l0 + 16);
$t15 = namespace\__loadF64($l1 + 16);
$s0 = ((int)(($t12 == $t13))) & ((int)(($t14 == $t15)));
return $s0;
B10:
$t16 = namespace\__loadF64($l0 + 8);
$t17 = namespace\__loadF64($l1 + 8);
$s0 = ((int)((($l2 & 255) === 4))) & ((int)(($t16 == $t17)));
return $s0;
B9:
$t18 = namespace\__loadF64($l0 + 8);
$t19 = namespace\__loadF64($l1 + 8);
$s0 = ((int)((($l2 & 255) === 5))) & ((int)(($t18 == $t19)));
return $s0;
B8:
if (((($l2 & 255) !== 6))) { goto B4; }
$t21 = namespace\__loadF64($l0 + 40);
$t22 = namespace\__loadF64($l1 + 40);
$t23 = namespace\__loadF64($l0 + 48);
$t24 = namespace\__loadF64($l1 + 48);
$t25 = namespace\__loadF64($l0 + 8);
$t26 = namespace\__loadF64($l1 + 8);
$t27 = namespace\__loadF64($l0 + 16);
$t28 = namespace\__loadF64($l1 + 16);
$t29 = namespace\__loadF64($l0 + 32);
$t30 = namespace\__loadF64($l1 + 32);
$t31 = namespace\__loadF64($l0 + 24);
$t32 = namespace\__loadF64($l1 + 24);
$s0 = (((int)(($t21 == $t22))) & ((int)(($t23 == $t24)))) & ((int)((((((int)(($t25 == $t26))) | ((((int)(($t27 == $t28))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t29 == $t30))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t31 == $t32))) << (2 & 31)) & 0xFFFFFFFF))) === 15)));
return $s0;
B7:
$t33 = namespace\__loadF64($l0 + 8);
$t34 = namespace\__loadF64($l1 + 8);
$s0 = ((int)((($l2 & 255) === 7))) & ((int)(($t33 == $t34)));
return $s0;
B6:
$t35 = namespace\__loadF64($l0 + 8);
$t36 = namespace\__loadF64($l1 + 8);
$s0 = ((int)((($l2 & 255) === 8))) & ((int)(($t35 == $t36)));
return $s0;
B5:
$t37 = namespace\__loadF64($l0 + 8);
$t38 = namespace\__loadF64($l1 + 8);
$s0 = ((int)((($l2 & 255) === 9))) & ((int)(($t37 == $t38)));
return $s0;
B4:
$s0 = 0;
return $s0;
B3:
$t39 = namespace\__loadF64($l0 + 8);
$t40 = namespace\__loadF64($l1 + 8);
$t41 = namespace\__loadF64($l0 + 16);
$t42 = namespace\__loadF64($l1 + 16);
$t43 = namespace\__loadF64($l0 + 32);
$t44 = namespace\__loadF64($l1 + 32);
$t45 = namespace\__loadF64($l0 + 24);
$t46 = namespace\__loadF64($l1 + 24);
return (int)((((((int)(($t39 == $t40))) | ((((int)(($t41 == $t42))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t43 == $t44))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t45 == $t46))) << (2 & 31)) & 0xFFFFFFFF))) === 15));
}
}
