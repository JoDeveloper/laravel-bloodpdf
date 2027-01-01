<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F852 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = 0;
if ((($l1 !== $l3))) { goto B7; }
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l1 === 0))) === 0))) { goto B13; }
$s0 = 1;
return $s0;
B13:
$l6 = ($l2 + $l5) & 0xFFFFFFFF;
$l7 = ($l0 + $l5) & 0xFFFFFFFF;
$t3 = (namespace\__loadI328U($l7));
if ($t3 === 0) { goto B29; } elseif ($t3 === 1) { goto B28; } elseif ($t3 === 2) { goto B27; } elseif ($t3 === 3) { goto B26; } elseif ($t3 === 4) { goto B25; } elseif ($t3 === 5) { goto B24; } elseif ($t3 === 6) { goto B23; } elseif ($t3 === 7) { goto B22; } elseif ($t3 === 8) { goto B21; } elseif ($t3 === 9) { goto B30; } else { goto B29; }
B30:
$l4 = 0;
if ((((namespace\__loadI328U($l6)) !== 9))) { goto B7; }
$t6 = namespace\__loadF64((($l7 + 8) & 0xFFFFFFFF));
$t7 = namespace\__loadF64((($l6 + 8) & 0xFFFFFFFF));
if ((($t6 != $t7))) { goto B7; }
$t9 = namespace\__loadF64((($l7 + 16) & 0xFFFFFFFF));
$t10 = namespace\__loadF64((($l6 + 16) & 0xFFFFFFFF));
if ((($t9 != $t10))) { goto B7; }
$t12 = namespace\__loadF64((($l7 + 24) & 0xFFFFFFFF));
$t13 = namespace\__loadF64((($l6 + 24) & 0xFFFFFFFF));
if ((($t12 != $t13))) { goto B7; }
$l7 = (namespace\__loadI32((($l7 + 32) & 0xFFFFFFFF)));
$l6 = (namespace\__loadI32((($l6 + 32) & 0xFFFFFFFF)));
if (((($l7 & 255) !== ($l6 & 255)))) { goto B7; }
if ((((($l7 >> (8 & 31)) & 255) !== (($l6 >> (8 & 31)) & 255)))) { goto B7; }
if ((((($l7 >> (16 & 31)) & 255) !== (($l6 >> (16 & 31)) & 255)))) { goto B7; }
if (((($l7 ^ $l6) < 16777216))) { goto B20; }
goto B7;
B29:
$l4 = 0;
if (((namespace\__loadI328U($l6)))) { goto B7; }
$t23 = namespace\__loadF64((($l7 + 8) & 0xFFFFFFFF));
$t24 = namespace\__loadF64((($l6 + 8) & 0xFFFFFFFF));
if ((($t23 != $t24))) { goto B7; }
goto B20;
B28:
$l4 = 0;
if ((((namespace\__loadI328U($l6)) !== 1))) { goto B7; }
$t28 = namespace\__loadF64((($l7 + 8) & 0xFFFFFFFF));
$t29 = namespace\__loadF64((($l6 + 8) & 0xFFFFFFFF));
if ((($t28 != $t29))) { goto B7; }
goto B20;
B27:
$l4 = 0;
if ((((namespace\__loadI328U($l6)) !== 2))) { goto B7; }
$t33 = namespace\__loadF64((($l7 + 8) & 0xFFFFFFFF));
$t34 = namespace\__loadF64((($l6 + 8) & 0xFFFFFFFF));
if ((($t33 != $t34))) { goto B7; }
goto B20;
B26:
$l4 = 0;
if ((((namespace\__loadI328U($l6)) !== 3))) { goto B7; }
$t38 = namespace\__loadF64((($l7 + 8) & 0xFFFFFFFF));
$t39 = namespace\__loadF64((($l6 + 8) & 0xFFFFFFFF));
if ((($t38 != $t39))) { goto B7; }
goto B20;
B25:
$l4 = 0;
if ((((namespace\__loadI328U($l6)) !== 4))) { goto B7; }
$t43 = namespace\__loadF64((($l7 + 8) & 0xFFFFFFFF));
$t44 = namespace\__loadF64((($l6 + 8) & 0xFFFFFFFF));
if ((($t43 != $t44))) { goto B7; }
goto B20;
B24:
$l4 = 0;
if ((((namespace\__loadI328U($l6)) !== 5))) { goto B7; }
$t48 = namespace\__loadF64((($l7 + 8) & 0xFFFFFFFF));
$t49 = namespace\__loadF64((($l6 + 8) & 0xFFFFFFFF));
if ((($t48 != $t49))) { goto B7; }
goto B20;
B23:
$l4 = 0;
if ((((namespace\__loadI328U($l6)) !== 6))) { goto B7; }
$t53 = namespace\__loadF64((($l7 + 8) & 0xFFFFFFFF));
$t54 = namespace\__loadF64((($l6 + 8) & 0xFFFFFFFF));
if ((($t53 != $t54))) { goto B7; }
goto B20;
B22:
$l4 = 0;
if ((((namespace\__loadI328U($l6)) !== 7))) { goto B7; }
$t58 = namespace\__loadF64((($l7 + 8) & 0xFFFFFFFF));
$t59 = namespace\__loadF64((($l6 + 8) & 0xFFFFFFFF));
if ((($t58 != $t59))) { goto B7; }
goto B20;
B21:
$l4 = 0;
if ((((namespace\__loadI328U($l6)) !== 8))) { goto B7; }
$t63 = namespace\__loadF64((($l7 + 8) & 0xFFFFFFFF));
$t64 = namespace\__loadF64((($l6 + 8) & 0xFFFFFFFF));
if ((($t63 != $t64))) { goto B7; }
B20:
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l5 = ($l5 + 40) & 0xFFFFFFFF;
continue 1;
}
B7:
return $l4;
}
}
