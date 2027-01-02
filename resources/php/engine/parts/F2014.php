<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2014 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1104::run($l3, $l1, $l2, 50.0);
$l4 = (namespace\__loadI328U($l3 + 40));
$l5 = (namespace\__loadF64($l3 + 8));
$l6 = (namespace\__loadF64($l3));
$l2 = 0;
$l1 = 0;
$t4 = ((namespace\__loadI328U($l3 + 16)) + 4294967295) & 0xFFFFFFFF;
if ($t4 === 0) { goto B17; } elseif ($t4 === 1) { goto B20; } elseif ($t4 === 2) { goto B19; } else { goto B18; }
B20:
$l6 = namespace\__fdiv($l5, (100.0));
$l1 = 1;
goto B17;
B19:
$l6 = namespace\__fdiv($l5, (100.0));
$l1 = 1;
goto B17;
B18:
$l1 = 1;
$l6 = 0.5;
B17:
$l7 = (namespace\__loadF64($l3 + 32));
$l5 = (namespace\__loadF64($l3 + 24));
$t7 = ($l4 + 4294967295) & 0xFFFFFFFF;
if ($t7 === 0) { goto B40; } elseif ($t7 === 1) { goto B44; } elseif ($t7 === 2) { goto B43; } else { goto B42; }
B44:
$l5 = namespace\__fdiv($l7, (100.0));
goto B41;
B43:
$l5 = namespace\__fdiv($l7, (100.0));
goto B41;
B42:
$l5 = 0.5;
B41:
$l2 = 1;
B40:
namespace\__storeI328($l0 + 24, $l2);
namespace\__storeF64($l0 + 16, $l5);
namespace\__storeI328($l0 + 8, $l1);
namespace\__storeF64($l0, $l6);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
