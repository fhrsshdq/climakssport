<?php
// update_models.php
$dir = __DIR__ . '/app/Models/';

function updateModel($filename, $content) {
    global $dir;
    file_put_contents($dir . $filename, "<?php\n\nnamespace App\\Models;\n\n" . $content);
}

updateModel('Customer.php', <<<EOT
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    use HasFactory, Notifiable;
    
    protected \$fillable = ['name', 'email', 'phone', 'password', 'address'];
    protected \$hidden = ['password'];
}
EOT
);

updateModel('Sales.php', <<<EOT
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
    use HasFactory;
    
    protected \$fillable = ['name', 'phone', 'whatsapp', 'is_active'];
}
EOT
);

updateModel('KategoriKendaraan.php', <<<EOT
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriKendaraan extends Model
{
    use HasFactory;
    
    protected \$table = 'kategori_kendaraans';
    protected \$fillable = ['name', 'description'];
    
    public function kendaraans() {
        return \$this->hasMany(Kendaraan::class);
    }
}
EOT
);

updateModel('Kendaraan.php', <<<EOT
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    use HasFactory;
    
    protected \$fillable = ['kategori_kendaraan_id', 'name', 'brand', 'model', 'year', 'price', 'description', 'image'];
    
    public function kategori() {
        return \$this->belongsTo(KategoriKendaraan::class, 'kategori_kendaraan_id');
    }
}
EOT
);

updateModel('KategoriSparepart.php', <<<EOT
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriSparepart extends Model
{
    use HasFactory;
    
    protected \$fillable = ['name'];
    
    public function spareparts() {
        return \$this->hasMany(Sparepart::class);
    }
}
EOT
);

updateModel('Sparepart.php', <<<EOT
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sparepart extends Model
{
    use HasFactory;
    
    protected \$fillable = ['kategori_sparepart_id', 'name', 'sku', 'price', 'stock', 'description', 'image'];
    
    public function kategori() {
        return \$this->belongsTo(KategoriSparepart::class, 'kategori_sparepart_id');
    }
}
EOT
);

updateModel('ReservasiTestDrive.php', <<<EOT
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservasiTestDrive extends Model
{
    use HasFactory;
    
    protected \$fillable = ['customer_id', 'kendaraan_id', 'sales_id', 'schedule_date', 'schedule_time', 'status', 'notes'];
    
    public function customer() {
        return \$this->belongsTo(Customer::class);
    }
    public function kendaraan() {
        return \$this->belongsTo(Kendaraan::class);
    }
    public function sales() {
        return \$this->belongsTo(Sales::class);
    }
}
EOT
);

updateModel('Transaksi.php', <<<EOT
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;
    
    protected \$fillable = ['invoice_number', 'customer_id', 'total_amount', 'payment_method', 'status'];
    
    public function customer() {
        return \$this->belongsTo(Customer::class);
    }
    public function details() {
        return \$this->hasMany(DetailTransaksi::class);
    }
}
EOT
);

updateModel('DetailTransaksi.php', <<<EOT
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    use HasFactory;
    
    protected \$fillable = ['transaksi_id', 'sparepart_id', 'quantity', 'unit_price', 'subtotal'];
    
    public function transaksi() {
        return \$this->belongsTo(Transaksi::class);
    }
    public function sparepart() {
        return \$this->belongsTo(Sparepart::class);
    }
}
EOT
);

updateModel('JenisService.php', <<<EOT
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisService extends Model
{
    use HasFactory;
    
    protected \$fillable = ['name', 'description', 'estimated_cost'];
}
EOT
);

updateModel('JadwalService.php', <<<EOT
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalService extends Model
{
    use HasFactory;
    
    protected \$fillable = ['date', 'time', 'quota'];
}
EOT
);

updateModel('BookingService.php', <<<EOT
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingService extends Model
{
    use HasFactory;
    
    protected \$fillable = ['customer_id', 'kendaraan_id', 'jenis_service_id', 'schedule_date', 'schedule_time', 'police_number', 'complaint', 'status'];
    
    public function customer() {
        return \$this->belongsTo(Customer::class);
    }
    public function kendaraan() {
        return \$this->belongsTo(Kendaraan::class);
    }
    public function jenisService() {
        return \$this->belongsTo(JenisService::class);
    }
}
EOT
);

echo "Models updated successfully.\n";
