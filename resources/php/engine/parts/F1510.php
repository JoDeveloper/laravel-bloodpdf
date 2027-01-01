<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1510 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$t1 = (namespace\__loadI328U($l1 + 48));
if ($t1 === 0) { goto B8; } elseif ($t1 === 1) { goto B11; } elseif ($t1 === 2) { goto B10; } elseif ($t1 === 3) { goto B9; } elseif ($t1 === 4) { goto B5; } elseif ($t1 === 5) { goto B4; } elseif ($t1 === 6) { goto B7; } elseif ($t1 === 7) { goto B6; } elseif ($t1 === 8) { goto B12; } else { goto B8; }
B12:
$l2 = 3;
if ((((namespace\__loadI328U($l1 + 55)) === 3))) { goto B18; }
$l2 = ((namespace\__loadI328U($l1 + 56)) + 1) & 0xFFFFFFFF;
B18:
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI328($l0, 0);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0 + 48, 1);
namespace\__storeI328($l0 + 24, $l2);
namespace\__storeF64($l0 + 40, (namespace\__loadF64($l1 + 40)));
namespace\__storeF64($l0 + 32, (namespace\__loadF64($l1)));
return;
B11:
$l3 = (namespace\__loadF64($l1));
namespace\__storeI328($l0 + 48, 0);
namespace\__storeI64($l0 + 40, 0);
$l3 = (F662::run($l3));
namespace\__storeF64($l0 + 32, $l3);
namespace\__storeI328($l0 + 24, 1);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l3);
namespace\__storeI328($l0, 1);
return;
B10:
namespace\__storeI328($l0 + 48, 0);
namespace\__storeI64($l0 + 40, 0);
namespace\__storeI328($l0 + 24, 2);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0, 2);
$l3 = (namespace\__loadF64($l1));
namespace\__storeF64($l0 + 32, $l3);
namespace\__storeF64($l0 + 8, $l3);
return;
B9:
namespace\__storeI328($l0 + 48, 0);
namespace\__storeI328($l0 + 24, 3);
namespace\__storeI328($l0, 3);
$l3 = (namespace\__loadF64($l1 + 40));
namespace\__storeF64($l0 + 40, $l3);
$l4 = (namespace\__loadF64($l1));
namespace\__storeF64($l0 + 32, $l4);
namespace\__storeF64($l0 + 16, $l3);
namespace\__storeF64($l0 + 8, $l4);
return;
B8:
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI328($l0, 0);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0 + 24, 0);
namespace\__storeI64($l0 + 32, 0);
namespace\__storeI64($l0 + 40, 0);
namespace\__storeI328($l0 + 48, 0);
return;
B7:
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI328($l0, 5);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI64($l0 + 32, 0);
namespace\__storeI328($l0 + 24, 5);
namespace\__storeI64($l0 + 40, 0);
namespace\__storeI328($l0 + 48, 0);
return;
B6:
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI328($l0, 6);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI64($l0 + 32, 0);
namespace\__storeI328($l0 + 24, 6);
namespace\__storeI64($l0 + 40, 0);
namespace\__storeI328($l0 + 48, 0);
return;
B5:
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI328($l0, 0);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0 + 48, 0);
namespace\__storeI64($l0 + 40, 0);
namespace\__storeI328($l0 + 24, 4);
namespace\__storeF64($l0 + 32, (namespace\__loadF64($l1)));
return;
B4:
namespace\__storeI328($l0 + 48, 0);
namespace\__storeF64($l0 + 40, (namespace\__loadF64($l1 + 32)));
namespace\__storeF64($l0 + 32, (namespace\__loadF64($l1 + 16)));
namespace\__storeI328($l0 + 24, (namespace\__loadI328U($l1 + 55)));
namespace\__storeF64($l0 + 16, (namespace\__loadF64($l1 + 24)));
namespace\__storeF64($l0 + 8, (namespace\__loadF64($l1 + 8)));
namespace\__storeI328($l0, (namespace\__loadI328U($l1 + 54)));
}
}
