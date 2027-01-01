<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1775 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
namespace\f99($l0, 40);
$l2 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$t2 = namespace\__loadI32($l1);
$l1 = ($l3) ? $l1 : $t2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B16; }
$l3 = (namespace\__loadI328U($l1));
$t5 = ($l3 + 4294967287) & 0xFFFFFFFF;
if ($t5 === 0) { goto B20; } elseif ($t5 === 1) { goto B22; } elseif ($t5 === 2) { goto B19; } elseif ($t5 === 3) { goto B19; } elseif ($t5 === 4) { goto B21; } else { goto B23; }
B23:
if ((((($l3 + 4294967256) & 0xFFFFFFFF) < 2))) { goto B29; }
if ((($l3 !== 92))) { goto B19; }
B29:
namespace\f99($l0, 92);
goto B15;
B22:
namespace\f98($l0, 1055250, 2);
goto B14;
B21:
namespace\f98($l0, 1054261, 2);
goto B14;
B20:
namespace\f98($l0, 1052466, 2);
goto B14;
B19:
if (((((($l3 + 4294967264) & 0xFFFFFFFF) & 255) < 95))) { goto B15; }
namespace\f99($l0, 63);
goto B14;
B16:
namespace\f99($l0, 41);
return;
B15:
namespace\f99($l0, $l3);
B14:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
}
}
