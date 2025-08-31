import AuthLayout from '@/layouts/auth-layout';
import { Head } from '@inertiajs/react';

export default function CadastroOficina() {
    return (
        <AuthLayout title="Cadastro da oficina" description="Insira os dados para terminar o cadastro da sua oficina">
            <Head title="Finalize o cadastro da oficina" />
        </AuthLayout>
    );
}
