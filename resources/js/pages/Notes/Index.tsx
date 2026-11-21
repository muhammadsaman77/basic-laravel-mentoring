
type NoteProps = {
    id: number;
    title: string;
    content: string;
};

export default function Index({data}: {data: NoteProps[]}) {
    return (
        <div className="p-6 text-gray-900">
            <h1 className="text-2xl font-bold mb-4">Ini adalah Notes kamu</h1>
            <ul>

                {data.map((note, index) => (
                    <li key={note.id}>
                        <h1>{index + 1}. {note.title}</h1>
                        <p className="text-gray-600">{note.content}</p>
                    </li>
                ))}
            </ul>
        </div>
    );
}
