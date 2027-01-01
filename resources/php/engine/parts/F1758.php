<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1758 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l7 = (namespace\__loadI64($l0 + 32));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B13; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l0 + 24)) + $l8) & 0xFFFFFFFF))) < 2))) { goto B18; }
namespace\__storeI328($l5, 0);
namespace\__storeI328($l3, 1);
B18:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
B13:
$l9 = (namespace\__loadI64($l0 + 8));
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l9))) { goto B37; }
$l11 = ((namespace\__loadI32($l0)) + (((($l10 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l11 + 80));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B45; }
if (((((F440::run(((namespace\__loadI32($l11 + 72)) + $l8) & 0xFFFFFFFF, 1224656)) & 1) === 0))) { goto B50; }
namespace\__storeI328($l5, 0);
B50:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l8 = ($l8 + 56) & 0xFFFFFFFF;
continue 1;
}
B45:
$l12 = (namespace\__loadI64($l11 + 104));
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l12))) { goto B36; }
$l8 = ($l13 & 0xFFFFFFFF);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l14 = ((namespace\__loadI32($l11 + 96)) + ((($l8 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t17 = (namespace\__loadI328U($l14));
if ($t17 === 0) { goto B76; } elseif ($t17 === 1) { goto B74; } elseif ($t17 === 2) { goto B74; } elseif ($t17 === 3) { goto B79; } elseif ($t17 === 4) { goto B79; } elseif ($t17 === 5) { goto B79; } elseif ($t17 === 6) { goto B75; } elseif ($t17 === 7) { goto B80; } elseif ($t17 === 8) { goto B79; } elseif ($t17 === 9) { goto B79; } elseif ($t17 === 10) { continue 1; } elseif ($t17 === 11) { goto B73; } elseif ($t17 === 12) { goto B73; } elseif ($t17 === 13) { goto B73; } elseif ($t17 === 14) { goto B73; } elseif ($t17 === 15) { goto B73; } elseif ($t17 === 16) { goto B73; } elseif ($t17 === 17) { goto B73; } elseif ($t17 === 18) { goto B73; } elseif ($t17 === 19) { goto B73; } elseif ($t17 === 20) { goto B73; } elseif ($t17 === 21) { goto B73; } elseif ($t17 === 22) { goto B78; } elseif ($t17 === 23) { goto B78; } elseif ($t17 === 24) { goto B78; } elseif ($t17 === 25) { goto B77; } elseif ($t17 === 26) { continue 1; } else { goto B73; }
B80:
namespace\__storeI328($l2, 1);
namespace\__storeI328($l1, 1);
$l8 = 0;
namespace\__storeI328($l5, 0);
$l7 = (namespace\__loadI64($l14 + 24));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { continue 2; }
F1758::run(((namespace\__loadI32($l14 + 16)) + $l8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l8 = ($l8 + 80) & 0xFFFFFFFF;
continue 1;
}
B79:
namespace\__storeI328($l5, 0);
namespace\__storeI328($l4, 1);
continue 1;
B78:
$l7 = (namespace\__loadI64($l14 + 16));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { continue 2; }
F1758::run(((namespace\__loadI32($l14 + 8)) + $l8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l8 = ($l8 + 80) & 0xFFFFFFFF;
continue 1;
}
B77:
$l8 = 0;
namespace\__storeI328($l5, 0);
namespace\__storeI328($l3, 1);
$l7 = (namespace\__loadI64($l14 + 16));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { continue 2; }
F1758::run(((namespace\__loadI32($l14 + 8)) + $l8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l8 = ($l8 + 88) & 0xFFFFFFFF;
continue 1;
}
B76:
namespace\__storeI328($l6, 1);
namespace\__storeI328($l1, 1);
continue 1;
B75:
$l15 = (namespace\__loadI32($l14 + 12));
$l8 = (namespace\__loadI32($l14 + 8));
namespace\__storeI328($l1, 1);
$l7 = 0;
$l16 = ($l14 + 24) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l16)) !== 0))) { goto B72; }
if ((($l8 !== 2))) { goto B72; }
if ((($l15 > 1))) { goto B72; }
goto B71;
B74:
namespace\__storeI328($l2, 1);
namespace\__storeI328($l1, 1);
B73:
namespace\__storeI328($l5, 0);
continue 1;
B72:
namespace\__storeI328($l5, 0);
$l7 = (namespace\__loadI64($l16));
B71:
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { continue 2; }
F1758::run(((namespace\__loadI32($l14 + 16)) + $l8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l8 = ($l8 + 80) & 0xFFFFFFFF;
continue 1;
}
break;
}
B37:
return;
B36:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
}
}
