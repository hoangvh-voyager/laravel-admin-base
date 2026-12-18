const labels: Record<string, string> = {
    manager: 'Manager',
    receptionist: 'Receptionist',
    technician: 'Technician',
};

export function positionLabel(position: string): string {
    return labels[position] ?? position;
}
