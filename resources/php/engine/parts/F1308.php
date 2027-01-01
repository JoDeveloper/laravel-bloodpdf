<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1308 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if ((($l1 !== 9))) { goto B11; }
$l1 = (F1308::run($l0, 32));
if (((($l1 & 65535) >= 16384))) { goto B10; }
$l3 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
goto B7;
B11:
$l3 = 0;
if ((($l1 < 32))) { goto B7; }
if (((F82::run($l1)) & 1)) { goto B7; }
$l4 = 0;
$l3 = 600;
$t6 = $l0 & 255;
if ($t6 === 0) { goto B29; } elseif ($t6 === 1) { goto B36; } elseif ($t6 === 2) { goto B29; } elseif ($t6 === 3) { goto B36; } elseif ($t6 === 4) { goto B33; } elseif ($t6 === 5) { goto B32; } elseif ($t6 === 6) { goto B31; } elseif ($t6 === 7) { goto B30; } elseif ($t6 === 8) { goto B7; } elseif ($t6 === 9) { goto B7; } elseif ($t6 === 10) { goto B7; } elseif ($t6 === 11) { goto B7; } elseif ($t6 === 12) { goto B35; } elseif ($t6 === 13) { goto B34; } else { goto B30; }
B36:
$l4 = 1;
goto B29;
B35:
$l3 = (($l1 === 32)) ? 250 : 556;
goto B7;
B34:
$l3 = (($l1 === 32)) ? 278 : 788;
goto B7;
B33:
$l4 = 2;
goto B29;
B32:
$l4 = 3;
goto B29;
B31:
$l4 = 4;
goto B29;
B30:
$l4 = 5;
B29:
F1330::run($l2, $l1);
$l5 = (namespace\__loadI64($l2));
if (((($l5 & 255) === 1))) { goto B61; }
$l3 = 39;
$t9 = ($l1 + 4294967010) & 0xFFFFFFFF;
if ($t9 === 0) { goto B8; } elseif ($t9 === 1) { goto B72; } else { goto B73; }
B73:
$t10 = ($l1 + 4294966992) & 0xFFFFFFFF;
if ($t10 === 0) { goto B71; } elseif ($t10 === 1) { goto B70; } else { goto B77; }
B77:
$t11 = ($l1 + 4294966946) & 0xFFFFFFFF;
if ($t11 === 0) { goto B69; } elseif ($t11 === 1) { goto B68; } else { goto B67; }
B72:
$l3 = 71;
goto B8;
B71:
$l3 = 41;
goto B8;
B70:
$l3 = 73;
goto B8;
B69:
$l3 = 51;
goto B8;
B68:
$l3 = 83;
goto B8;
B67:
if ((($l1 === 8378))) { goto B9; }
$l3 = 31;
goto B8;
B61:
$l1 = ((($l5 & 0xFFFFFFFF)) >> (8 & 31)) & 255;
$l3 = ($l1 + 4294967264) & 0xFFFFFFFF;
$l3 = (($l3 > $l1)) ? 0 : $l3;
goto B8;
B10:
namespace\f45(952456565, 6);
namespace\__trap();
B9:
$l3 = 23;
B8:
$l1 = (namespace\__loadI328U(((((((($l4 * 224) & 0xFFFFFFFF)) + $l3) & 0xFFFFFFFF) + 1225968) & 0xFFFFFFFF)));
if ((($l1 >= 70))) { goto B114; }
$l3 = (namespace\__loadI3216U((((($l1 << (1 & 31)) & 0xFFFFFFFF) + 1227312) & 0xFFFFFFFF)));
goto B7;
B114:
namespace\f48(952456565, 73);
namespace\__trap();
B7:
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
}
}
